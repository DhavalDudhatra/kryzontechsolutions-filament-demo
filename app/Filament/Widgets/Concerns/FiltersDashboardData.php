<?php

namespace App\Filament\Widgets\Concerns;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Throwable;

/** @template TModel of \Illuminate\Database\Eloquent\Model */
trait FiltersDashboardData
{
    protected function parseFilterDate(mixed $value): ?CarbonInterface
    {
        if ($value instanceof CarbonInterface) {
            return $value;
        }

        if (is_string($value) && filled($value)) {
            try {
                return Carbon::parse($value);
            } catch (Throwable) {
                return null;
            }
        }

        return null;
    }

    /**
     * @return array{0: CarbonInterface, 1: CarbonInterface}
     */
    protected function resolveDateRange(mixed $start, mixed $end,
        ?CarbonInterface $defaultStart = null,
        ?CarbonInterface $defaultEnd = null): array
    {
        $start = $this->parseFilterDate($start) ?? $defaultStart ?? now()->startOfYear();
        $end = $this->parseFilterDate($end) ?? $defaultEnd ?? now();

        if ($end->lt($start)) {
            [$start, $end] = [$end, $start];
        }

        return [$start->copy()->startOfDay(), $end->copy()->endOfDay()];
    }

    /**
     * Single cached snapshot for all dashboard widgets (one cache lookup, aggregate queries).
     *
     * @return array{new_users: int, total_products: int, new_products: int, active: int, inactive: int, orders: int, revenue: float, pending_orders: int, low_stock: int, monthly: Collection<string, int>, monthly_revenue: Collection<string, float>}
     */
    protected function dashboardSnapshot(CarbonInterface $start, CarbonInterface $end): array
    {
        // Database store works in both Octane and the built-in server; avoids bind-mounted file cache writes.
        return Cache::remember(
            'dashboard_snapshot_v3:'.$start->toDateString().':'.$end->toDateString(),
            60,
            function () use ($start, $end): array {
                $productCounts = Product::query()
                    ->selectRaw('COUNT(*) as total_products')
                    ->selectRaw('SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as new_products', [$start, $end])
                    ->selectRaw('SUM(CASE WHEN created_at BETWEEN ? AND ? AND is_active = ? THEN 1 ELSE 0 END) as active_count', [$start, $end, true])
                    ->selectRaw('SUM(CASE WHEN created_at BETWEEN ? AND ? AND is_active = ? THEN 1 ELSE 0 END) as inactive_count', [$start, $end, false])
                    ->first();

                $orderQuery = Order::query()->whereBetween('created_at', [$start, $end]);

                $orders = (clone $orderQuery)->count();
                $revenue = (float) (clone $orderQuery)
                    ->where('status', '!=', OrderStatus::Cancelled)
                    ->sum('total_amount');
                $pendingOrders = (clone $orderQuery)->where('status', OrderStatus::Pending)->count();

                $lowStock = Product::query()
                    ->where('is_active', true)
                    ->where(function ($q): void {
                        $q->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                            ->orWhere(fn ($q2) => $q2->whereNull('low_stock_threshold')->where('stock_quantity', '<=', 10));
                    })->count();

                return [
                    'new_users' => User::query()->whereBetween('created_at', [$start, $end])->count(),
                    'total_products' => (int) ($productCounts?->getAttribute('total_products') ?? 0),
                    'new_products' => (int) ($productCounts?->getAttribute('new_products') ?? 0),
                    'active' => (int) ($productCounts?->getAttribute('active_count') ?? 0),
                    'inactive' => (int) ($productCounts?->getAttribute('inactive_count') ?? 0),
                    'orders' => $orders,
                    'revenue' => $revenue,
                    'pending_orders' => $pendingOrders,
                    'low_stock' => $lowStock,
                    'monthly' => $this->monthlyCounts(Product::query()->whereBetween('created_at', [$start, $end])),
                    'monthly_revenue' => $this->monthlyRevenue((clone $orderQuery)->where('status', '!=', OrderStatus::Cancelled)),
                ];
            },
        );
    }

    /**
     * @param  Builder  $query
     * @return Collection<string, float>
     */
    protected function monthlyRevenue(Builder $query): Collection
    {
        $driver = $query->getConnection()->getConfig('driver');
        $select = $driver === 'sqlite'
            ? "strftime('%Y', created_at) as year, strftime('%m', created_at) as month, SUM(total_amount) as total"
            : 'YEAR(created_at) as year, MONTH(created_at) as month, SUM(total_amount) as total';

        return $query->selectRaw($select)
            ->groupBy('year', 'month')
            ->get()
            ->mapWithKeys(fn ($row): array => [
                sprintf(
                    '%04d-%02d',
                    (int) $row->getAttribute('year'),
                    (int) $row->getAttribute('month'),
                ) => (float) $row->getAttribute('total'),
            ]);
    }

    /**
     * @param  Builder  $query
     * @return Collection<string, int>
     */
    protected function monthlyCounts(Builder $query): Collection
    {
        $driver = $query->getConnection()->getConfig('driver');
        $select = $driver === 'sqlite'
            ? "strftime('%Y', created_at) as year, strftime('%m', created_at) as month, COUNT(*) as total"
            : 'YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total';

        return $query->selectRaw($select)
            ->groupBy('year', 'month')
            ->get()
            ->mapWithKeys(fn ($row): array => [
                sprintf(
                    '%04d-%02d',
                    (int) $row->getAttribute('year'),
                    (int) $row->getAttribute('month'),
                ) => (int) $row->getAttribute('total'),
            ]);
    }

    /**
     * @param  Collection<string, int>  $counts
     * @return array{labels: list<string>, data: list<float>}
     */
    protected function monthlySeries(Collection $counts, CarbonInterface $start, CarbonInterface $end): array
    {
        $withYear = ! $start->isSameYear($end);
        $current = $start->copy()->startOfMonth();
        $labels = [];
        $data = [];
        $countByMonth = $counts->all();

        while ($current->lte($end)) {
            $labels[] = $current->format($withYear ? 'M y' : 'M');
            $data[] = (float) ($countByMonth[$current->format('Y-m')] ?? 0);
            $current = $current->addMonth();
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
