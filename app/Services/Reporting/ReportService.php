<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Enums\OrderStatus;
use App\Enums\ReportType;
use App\Models\InventoryStock;
use App\Models\LegalEntity;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PurchaseBill;
use App\Models\RefundWorkflow;
use App\Models\ReturnRequest;
use App\Models\TaxRecord;
use App\Services\Accounting\FinancialReportingService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/** Builds every report exclusively from transactional database tables. */
class ReportService
{
    public function __construct(
        private readonly FinancialReportingService $financialReportingService,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function build(ReportType $type, array $filters = []): ReportDataset
    {
        return match ($type) {
            ReportType::Sales => $this->sales($filters),
            ReportType::Inventory => $this->inventory($filters),
            ReportType::Purchases => $this->purchases($filters),
            ReportType::SellerPerformance => $this->sellerPerformance($filters),
            ReportType::Financial => $this->financial($filters),
            ReportType::Tax => $this->tax($filters),
            ReportType::Returns => $this->returns($filters),
        };
    }

    /** @return array{0: Carbon, 1: Carbon} */
    public function period(array $filters): array
    {
        $start = Carbon::parse($filters['date_from'] ?? Carbon::now()->startOfMonth()->toDateString())->startOfDay();
        $end = Carbon::parse($filters['date_to'] ?? Carbon::now()->toDateString())->endOfDay();

        if ($end->lessThan($start)) {
            throw new InvalidArgumentException('Report end date cannot be before the start date.');
        }

        return [$start, $end];
    }

    private function sales(array $filters): ReportDataset
    {
        [$start, $end] = $this->period($filters);

        $orders = Order::query()
            ->selectRaw('DATE(created_at) as period, COUNT(*) as order_count, COALESCE(SUM(total_amount), 0) as gross_sales, COALESCE(SUM(shipping_amount), 0) as shipping_amount, COALESCE(SUM(total_amount - shipping_amount), 0) as net_sales')
            ->whereBetween('created_at', [$start, $end])
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->when($filters['merchant_id'] ?? null, fn ($query, $merchantId) => $query->where('merchant_id', $merchantId))
            ->groupByRaw('DATE(created_at)')
            ->orderBy('period')
            ->get();

        $units = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->selectRaw('DATE(orders.created_at) as period, COALESCE(SUM(order_items.quantity), 0) as units')
            ->whereBetween('orders.created_at', [$start, $end])
            ->where('orders.status', '!=', OrderStatus::Cancelled->value)
            ->when($filters['merchant_id'] ?? null, fn ($query, $merchantId) => $query->where('orders.merchant_id', $merchantId))
            ->groupByRaw('DATE(orders.created_at)')
            ->pluck('units', 'period');

        $rows = $orders->map(fn ($row): array => [
            'period' => (string) $row->period,
            'order_count' => (int) $row->order_count,
            'units' => (int) ($units[$row->period] ?? 0),
            'gross_sales' => round((float) $row->gross_sales, 2),
            'shipping_amount' => round((float) $row->shipping_amount, 2),
            'net_sales' => round((float) $row->net_sales, 2),
        ])->all();

        $totals = $this->sumRows($rows, ['order_count', 'units', 'gross_sales', 'shipping_amount', 'net_sales']);

        $validation = Order::query()
            ->whereBetween('created_at', [$start, $end])
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->when($filters['merchant_id'] ?? null, fn ($query, $merchantId) => $query->where('merchant_id', $merchantId))
            ->selectRaw('COUNT(*) as order_count, COALESCE(SUM(total_amount), 0) as gross_sales')
            ->first();

        return new ReportDataset(
            ReportType::Sales,
            [
                'period' => 'Date',
                'order_count' => 'Orders',
                'units' => 'Units',
                'gross_sales' => 'Gross Sales',
                'shipping_amount' => 'Shipping',
                'net_sales' => 'Net Sales',
            ],
            $rows,
            $totals,
            [
                $this->check('Order count matches orders table', (float) ($validation->order_count ?? 0), (float) $totals['order_count']),
                $this->check('Gross sales matches orders table', (float) ($validation->gross_sales ?? 0), (float) $totals['gross_sales']),
                $this->check('Net sales equals gross sales minus shipping', round((float) $totals['gross_sales'] - (float) $totals['shipping_amount'], 2), (float) $totals['net_sales']),
            ],
        );
    }

    private function inventory(array $filters): ReportDataset
    {
        $rows = InventoryStock::query()
            ->join('products', 'products.id', '=', 'inventory_stocks.product_id')
            ->join('warehouses', 'warehouses.id', '=', 'inventory_stocks.warehouse_id')
            ->when($filters['warehouse_id'] ?? null, fn ($query, $warehouseId) => $query->where('inventory_stocks.warehouse_id', $warehouseId))
            ->orderBy('products.name')
            ->get([
                'inventory_stocks.product_id',
                'inventory_stocks.warehouse_id',
                'products.name as product_name',
                'warehouses.name as warehouse_name',
                'inventory_stocks.quantity',
                'inventory_stocks.reserved_quantity',
                'inventory_stocks.available_quantity',
                'inventory_stocks.cost_price',
            ])
            ->map(fn ($row): array => [
                'product' => (string) $row->product_name,
                'sku' => '',
                'warehouse' => (string) $row->warehouse_name,
                'quantity' => (int) $row->quantity,
                'reserved' => (int) $row->reserved_quantity,
                'available' => (int) $row->available_quantity,
                'unit_cost' => round((float) ($row->cost_price ?? 0), 2),
                'stock_value' => round((float) ($row->cost_price ?? 0) * (int) $row->quantity, 2),
            ])->all();

        $totals = $this->sumRows($rows, ['quantity', 'reserved', 'available', 'stock_value']);

        $validation = DB::table('inventory_stocks')
            ->when($filters['warehouse_id'] ?? null, fn ($query, $warehouseId) => $query->where('warehouse_id', $warehouseId))
            ->selectRaw('COALESCE(SUM(quantity), 0) as quantity, COALESCE(SUM(reserved_quantity), 0) as reserved, COALESCE(SUM(available_quantity), 0) as available')
            ->first();

        return new ReportDataset(
            ReportType::Inventory,
            [
                'product' => 'Product',
                'sku' => 'SKU',
                'warehouse' => 'Warehouse',
                'quantity' => 'Quantity',
                'reserved' => 'Reserved',
                'available' => 'Available',
                'unit_cost' => 'Unit Cost',
                'stock_value' => 'Stock Value',
            ],
            $rows,
            $totals,
            [
                $this->check('Quantity matches inventory stocks', (float) ($validation->quantity ?? 0), (float) $totals['quantity']),
                $this->check('Reserved matches inventory stocks', (float) ($validation->reserved ?? 0), (float) $totals['reserved']),
                $this->check('Available matches inventory stocks', (float) ($validation->available ?? 0), (float) $totals['available']),
            ],
        );
    }

    private function purchases(array $filters): ReportDataset
    {
        [$start, $end] = $this->period($filters);

        $bills = PurchaseBill::query()
            ->with('supplier:id,name')
            ->whereBetween('created_at', [$start, $end])
            ->when($filters['supplier_id'] ?? null, fn ($query, $supplierId) => $query->where('supplier_id', $supplierId))
            ->orderBy('created_at')
            ->get()
            ->map(fn (PurchaseBill $bill): array => [
                'bill_number' => $bill->bill_number,
                'supplier' => (string) ($bill->supplier?->name ?? ''),
                'bill_date' => $bill->created_at?->toDateString() ?? '',
                'due_date' => $bill->due_date?->toDateString() ?? '',
                'status' => (string) $bill->status,
                'subtotal' => round((float) $bill->subtotal, 2),
                'tax_amount' => round((float) $bill->tax_amount, 2),
                'total_amount' => round((float) $bill->total_amount, 2),
            ])->all();

        $totals = $this->sumRows($bills, ['subtotal', 'tax_amount', 'total_amount']);

        $validation = PurchaseBill::query()
            ->whereBetween('created_at', [$start, $end])
            ->when($filters['supplier_id'] ?? null, fn ($query, $supplierId) => $query->where('supplier_id', $supplierId))
            ->selectRaw('COALESCE(SUM(subtotal), 0) as subtotal, COALESCE(SUM(tax_amount), 0) as tax_amount, COALESCE(SUM(total_amount), 0) as total_amount')
            ->first();

        return new ReportDataset(
            ReportType::Purchases,
            [
                'bill_number' => 'Bill Number',
                'supplier' => 'Supplier',
                'bill_date' => 'Bill Date',
                'due_date' => 'Due Date',
                'status' => 'Status',
                'subtotal' => 'Subtotal',
                'tax_amount' => 'Tax',
                'total_amount' => 'Total',
            ],
            $bills,
            $totals,
            [
                $this->check('Bill totals match purchase bills', (float) ($validation->total_amount ?? 0), (float) $totals['total_amount']),
                $this->check('Subtotal plus tax equals total', round((float) $totals['subtotal'] + (float) $totals['tax_amount'], 2), (float) $totals['total_amount']),
            ],
        );
    }

    private function sellerPerformance(array $filters): ReportDataset
    {
        [$start, $end] = $this->period($filters);

        $orderStats = Order::query()
            ->selectRaw('merchant_id, COUNT(*) as order_count, COALESCE(SUM(total_amount), 0) as gross_sales, COALESCE(SUM(total_amount - shipping_amount), 0) as net_sales')
            ->whereNotNull('merchant_id')
            ->whereBetween('created_at', [$start, $end])
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->groupBy('merchant_id');

        $rows = DB::table('merchants')
            ->joinSub($orderStats, 'order_stats', 'order_stats.merchant_id', '=', 'merchants.id')
            ->whereNull('merchants.deleted_at')
            ->when($filters['merchant_id'] ?? null, fn ($query, $merchantId) => $query->where('merchants.id', $merchantId))
            ->orderByDesc('order_stats.gross_sales')
            ->get([
                'merchants.name as seller',
                'order_stats.order_count',
                'order_stats.gross_sales',
                'order_stats.net_sales',
            ])
            ->map(fn ($row): array => [
                'seller' => (string) $row->seller,
                'order_count' => (int) $row->order_count,
                'gross_sales' => round((float) $row->gross_sales, 2),
                'net_sales' => round((float) $row->net_sales, 2),
            ])->all();

        $totals = $this->sumRows($rows, ['order_count', 'gross_sales', 'net_sales']);

        $validation = Order::query()
            ->whereNotNull('merchant_id')
            ->whereBetween('created_at', [$start, $end])
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->when($filters['merchant_id'] ?? null, fn ($query, $merchantId) => $query->where('merchant_id', $merchantId))
            ->selectRaw('COALESCE(SUM(total_amount), 0) as gross_sales')
            ->first();

        return new ReportDataset(
            ReportType::SellerPerformance,
            [
                'seller' => 'Seller',
                'order_count' => 'Orders',
                'gross_sales' => 'Gross Sales',
                'net_sales' => 'Net Sales',
            ],
            $rows,
            $totals,
            [
                $this->check('Seller gross sales match orders', (float) ($validation->gross_sales ?? 0), (float) $totals['gross_sales']),
            ],
        );
    }

    private function financial(array $filters): ReportDataset
    {
        [$start, $end] = $this->period($filters);

        $entity = LegalEntity::query()
            ->withoutGlobalScopes()
            ->when($filters['legal_entity_id'] ?? null, fn ($query, $legalEntityId) => $query->whereKey($legalEntityId))
            ->orderBy('id')
            ->first();

        if (! $entity instanceof LegalEntity) {
            return new ReportDataset(
                ReportType::Financial,
                ['metric' => 'Metric', 'amount' => 'Amount'],
                [],
                ['revenue' => 0.0, 'expenses' => 0.0, 'net_profit' => 0.0],
                [$this->check('Legal entity selected', 1, 0)],
            );
        }

        $profitAndLoss = $this->financialReportingService->profitAndLoss($entity, $start, $end);

        $rows = [
            ['metric' => 'Revenue', 'amount' => $profitAndLoss['revenue']],
            ['metric' => 'Expenses', 'amount' => $profitAndLoss['expenses']],
            ['metric' => 'Net Profit', 'amount' => $profitAndLoss['net_profit']],
        ];

        return new ReportDataset(
            ReportType::Financial,
            ['metric' => 'Metric', 'amount' => 'Amount'],
            $rows,
            [
                'revenue' => $profitAndLoss['revenue'],
                'expenses' => $profitAndLoss['expenses'],
                'net_profit' => $profitAndLoss['net_profit'],
            ],
            [
                $this->check(
                    'Net profit equals revenue minus expenses',
                    round($profitAndLoss['revenue'] - $profitAndLoss['expenses'], 2),
                    $profitAndLoss['net_profit'],
                ),
            ],
        );
    }

    private function tax(array $filters): ReportDataset
    {
        [$start, $end] = $this->period($filters);

        $rows = TaxRecord::query()
            ->whereDate('tax_period_start', '<=', $end->toDateString())
            ->whereDate('tax_period_end', '>=', $start->toDateString())
            ->when($filters['legal_entity_id'] ?? null, fn ($query, $legalEntityId) => $query->where('legal_entity_id', $legalEntityId))
            ->orderBy('tax_period_start')
            ->get()
            ->map(fn (TaxRecord $record): array => [
                'jurisdiction' => $record->tax_jurisdiction,
                'type' => $record->tax_type,
                'period_start' => $record->tax_period_start?->toDateString() ?? '',
                'period_end' => $record->tax_period_end?->toDateString() ?? '',
                'taxable_amount' => round((float) $record->taxable_amount, 2),
                'tax_rate' => round((float) $record->tax_rate, 2),
                'tax_amount' => round((float) $record->tax_amount, 2),
            ])->all();

        $totals = $this->sumRows($rows, ['taxable_amount', 'tax_amount']);

        $rateMismatch = collect($rows)->contains(
            static fn (array $row): bool => abs($row['tax_amount'] - round($row['taxable_amount'] * $row['tax_rate'], 2)) > 0.01,
        );

        return new ReportDataset(
            ReportType::Tax,
            [
                'jurisdiction' => 'Jurisdiction',
                'type' => 'Tax Type',
                'period_start' => 'Period Start',
                'period_end' => 'Period End',
                'taxable_amount' => 'Taxable Amount',
                'tax_rate' => 'Rate',
                'tax_amount' => 'Tax Amount',
            ],
            $rows,
            $totals,
            [
                [
                    'name' => 'Tax amounts match taxable amount and rate',
                    'expected' => 0.0,
                    'actual' => $rateMismatch ? 1.0 : 0.0,
                    'passed' => ! $rateMismatch,
                ],
            ],
        );
    }

    private function returns(array $filters): ReportDataset
    {
        [$start, $end] = $this->period($filters);

        $returnRequests = ReturnRequest::query()
            ->with(['order:id,order_number', 'refundWorkflow'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get();

        $rows = $returnRequests->map(fn (ReturnRequest $returnRequest): array => [
            'return_number' => 'RET-'.$returnRequest->id,
            'order_number' => (string) ($returnRequest->order?->order_number ?? ''),
            'status' => $returnRequest->status->value,
            'processed' => $returnRequest->is_processed ? 'Yes' : 'No',
            'refund_amount' => round((float) ($returnRequest->refundWorkflow?->refund_amount ?? 0), 2),
        ])->all();

        $totals = $this->sumRows($rows, ['refund_amount']);

        $approvedRefunds = RefundWorkflow::query()
            ->whereIn('return_request_id', $returnRequests->modelKeys())
            ->selectRaw('COALESCE(SUM(refund_amount), 0) as refund_amount')
            ->value('refund_amount');

        return new ReportDataset(
            ReportType::Returns,
            [
                'return_number' => 'Return',
                'order_number' => 'Order',
                'status' => 'Status',
                'processed' => 'Processed',
                'refund_amount' => 'Refund',
            ],
            $rows,
            $totals,
            [
                $this->check('Refund total matches refund workflows', (float) $approvedRefunds, (float) $totals['refund_amount']),
            ],
        );
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  list<string>  $keys
     * @return array<string, float|int>
     */
    private function sumRows(array $rows, array $keys): array
    {
        $totals = [];

        foreach ($keys as $key) {
            $sum = array_sum(array_map(static fn (array $row): float => (float) ($row[$key] ?? 0), $rows));
            $totals[$key] = in_array($key, ['order_count', 'units', 'quantity', 'reserved', 'available'], true)
                ? (int) $sum
                : round($sum, 2);
        }

        return $totals;
    }

    /**
     * @return array{name: string, expected: float, actual: float, passed: bool}
     */
    private function check(string $name, float $expected, float $actual): array
    {
        return [
            'name' => $name,
            'expected' => round($expected, 2),
            'actual' => round($actual, 2),
            'passed' => abs($expected - $actual) <= 0.01,
        ];
    }
}
