<?php

namespace App\Filament\Widgets;

use App\Enums\Permission;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Widgets\Concerns\FiltersDashboardData;
use App\Filament\Widgets\Concerns\IsNotLazyLoaded;
use Carbon\CarbonInterface;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class StatsOverview extends StatsOverviewWidget
{
    /** @use FiltersDashboardData<Model> */
    use FiltersDashboardData;

    use InteractsWithPageFilters;
    use IsNotLazyLoaded;

    protected static ?int $sort = 1;

    // Only users who can view products see these stats.
    public static function canView(): bool
    {
        return Gate::allows(Permission::ProductsView->value);
    }

    protected function getStats(): array
    {
        // Date range chosen in the dashboard filters.
        [$start, $end] = $this->resolveDateRange(
            $this->pageFilters['startDate'] ?? null,
            $this->pageFilters['endDate'] ?? null,
        );

        $snapshot = $this->dashboardSnapshot($start, $end);
        $newUsers = $snapshot['new_users'];
        $totalProducts = $snapshot['total_products'];
        $newProducts = $snapshot['new_products'];
        $orders = $snapshot['orders'];
        $revenue = $snapshot['revenue'];
        $pendingOrders = $snapshot['pending_orders'];
        $lowStock = $snapshot['low_stock'];

        $periodDescription = filled($this->pageFilters['startDate'] ?? null) || filled($this->pageFilters['endDate'] ?? null)
            ? 'in the selected period'
            : 'this year so far';

        $monthly = $this->monthlySeries($snapshot['monthly'], $start, $end)['data'];
        $monthlyRevenue = $this->monthlyRevenueSeries($snapshot['monthly_revenue'], $start, $end);

        $needsAttention = $pendingOrders + $lowStock;

        return [
            Stat::make('Revenue', 'Rs. '.number_format($revenue, 2))
                ->description("Total earned {$periodDescription}")
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('success')
                ->chart($monthlyRevenue)
                ->url(OrderResource::getUrl()),

            Stat::make('Orders', $orders)
                ->description($pendingOrders > 0
                    ? "{$pendingOrders} waiting to be processed"
                    : "Orders {$periodDescription}")
                ->icon(Heroicon::OutlinedShoppingBag)
                ->color($pendingOrders > 0 ? 'warning' : 'primary')
                ->chart($monthly)
                ->url(OrderResource::getUrl()),

            Stat::make('Products in your shop', $totalProducts)
                ->description('Everything you sell')
                ->icon(Heroicon::OutlinedCube)
                ->color('primary')
                ->chart($monthly)
                ->url(ProductResource::getUrl()),

            Stat::make('New this period', $newProducts + $newUsers)
                ->description("{$newProducts} new products · {$newUsers} new customers")
                ->icon(Heroicon::OutlinedSparkles)
                ->color('info')
                ->url(ProductResource::getUrl()),

            Stat::make('Needs attention', $needsAttention)
                ->description($needsAttention > 0
                    ? "{$pendingOrders} orders pending · {$lowStock} low on stock"
                    : 'All caught up! Nothing needs action.')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color($needsAttention > 0 ? 'danger' : 'gray')
                ->url(ProductResource::getUrl()),

            Stat::make('Customers', $newUsers)
                ->description("Signed up {$periodDescription}")
                ->icon(Heroicon::OutlinedUsers)
                ->color('info')
                ->url(UserResource::getUrl()),
        ];
    }

    /**
     * @param  Collection<string, float>  $counts
     * @return list<float>
     */
    private function monthlyRevenueSeries(Collection $counts, CarbonInterface $start, CarbonInterface $end): array
    {
        $current = $start->copy()->startOfMonth();
        $data = [];
        $byMonth = $counts->all();

        while ($current->lte($end)) {
            $data[] = (float) ($byMonth[$current->format('Y-m')] ?? 0);
            $current = $current->addMonth();
        }

        if (count($data) === 0) {
            return [0.0];
        }

        // Filament sparklines need a visible trend even when flat.
        return array_map(fn (float $v) => $v + 1, $data);
    }
}
