<?php

namespace App\Services;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Purchase workflow: order creation with server-computed totals, and
 * goods receipt which posts stock-in movements. Never trust client totals.
 */
class PurchaseService
{
    public function __construct(private readonly StockService $stock) {}

    /**
     * @param  list<array{product_id:int, quantity:int, unit_price:float|int|string}>  $items
     */
    public function createOrder(Supplier $supplier, array $items): PurchaseOrder
    {
        if ($items === []) {
            throw new InvalidArgumentException('A purchase order needs at least one item.');
        }

        return DB::transaction(function () use ($supplier, $items): PurchaseOrder {
            $subtotal = collect($items)->reduce(
                fn ($carry, array $item) => $carry + $this->validatedLineTotal($item),
                0.0
            );

            $order = PurchaseOrder::create([
                'order_number' => $this->nextNumber('PO'),
                'supplier_id' => $supplier->id,
                'status' => PurchaseOrder::STATUS_ORDERED,
                'subtotal' => $subtotal,
                'total_amount' => $subtotal,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $this->validatedLineTotal($item),
                ]);
            }

            return $order->load('items');
        });
    }

    /**
     * @param  list<array{purchase_order_item_id:int, quantity:int}>  $items
     */
    public function receiveGoods(PurchaseOrder $order, Warehouse $warehouse, array $items): GoodsReceipt
    {
        return DB::transaction(function () use ($order, $warehouse, $items): GoodsReceipt {
            $receipt = GoodsReceipt::create([
                'receipt_number' => $this->nextNumber('GRN'),
                'purchase_order_id' => $order->id,
                'warehouse_id' => $warehouse->id,
            ]);

            foreach ($items as $item) {
                $line = $order->items()->whereKey($item['purchase_order_item_id'])->firstOrFail();
                $alreadyReceived = (int) $line->receiptItems()->sum('quantity');
                $quantity = (int) $item['quantity'];

                if ($quantity <= 0 || $alreadyReceived + $quantity > (int) $line->quantity) {
                    throw new InvalidArgumentException("Cannot receive {$quantity} on line {$line->id}: ordered {$line->quantity}, already received {$alreadyReceived}.");
                }

                $receipt->items()->create([
                    'purchase_order_item_id' => $line->id,
                    'quantity' => $quantity,
                ]);

                $this->stock->recordIn($line->product, $warehouse, $quantity, $receipt, referenceId: $receipt->id, notes: "GRN {$receipt->receipt_number}");
            }

            $fullyReceived = $order->items()->get()->every(
                fn ($line) => (int) $line->receiptItems()->sum('quantity') >= (int) $line->quantity
            );

            if ($fullyReceived) {
                $order->update(['status' => PurchaseOrder::STATUS_RECEIVED]);
            }

            return $receipt->load('items');
        });
    }

    private function validatedLineTotal(array $item): float
    {
        $quantity = (int) ($item['quantity'] ?? 0);
        $unitPrice = (float) ($item['unit_price'] ?? 0);

        if ($quantity <= 0 || $unitPrice < 0) {
            throw new InvalidArgumentException('Each line needs a positive quantity and a non-negative unit price.');
        }

        return round($quantity * $unitPrice, 2);
    }

    private function nextNumber(string $prefix): string
    {
        return $prefix.'-'.now()->format('Ymd').'-'.str_pad((string) (PurchaseOrder::count() + GoodsReceipt::count() + 1), 4, '0', STR_PAD_LEFT);
    }
}
