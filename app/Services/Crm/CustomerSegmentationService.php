<?php

declare(strict_types=1);

namespace App\Services\Crm;

use App\Models\Customer;
use App\Models\CustomerSegment;
use App\Models\Invoice;
use Illuminate\Support\Carbon;

/** Recalculates dynamic customer segment membership from invoice history. */
class CustomerSegmentationService
{
    /**
     * Supported criteria: min_total_spend, min_invoice_count,
     * last_invoice_within_days, require_email, is_active.
     *
     * @return int Number of members after refresh.
     */
    public function refresh(CustomerSegment $segment): int
    {
        $criteria = $segment->criteria ?? [];

        $stats = Invoice::query()
            ->selectRaw('customer_id, SUM(total_amount) as total_spend, COUNT(*) as invoice_count, MAX(created_at) as last_invoice_at')
            ->whereNotNull('customer_id')
            ->groupBy('customer_id');

        $query = Customer::query()
            ->select('customers.*')
            ->leftJoinSub($stats, 'invoice_stats', 'invoice_stats.customer_id', '=', 'customers.id')
            ->where('customers.is_active', (bool) ($criteria['is_active'] ?? true));

        if (($minimum = $criteria['min_total_spend'] ?? null) !== null && $minimum !== '') {
            $query->whereRaw('COALESCE(invoice_stats.total_spend, 0) >= CAST(? AS DECIMAL(12,2))', [(float) $minimum]);
        }

        if (($minimum = $criteria['min_invoice_count'] ?? null) !== null && $minimum !== '') {
            $query->whereRaw('COALESCE(invoice_stats.invoice_count, 0) >= CAST(? AS INTEGER)', [(int) $minimum]);
        }

        if (($days = $criteria['last_invoice_within_days'] ?? null) !== null && $days !== '') {
            $query->where(
                'invoice_stats.last_invoice_at',
                '>=',
                Carbon::now()->subDays((int) $days)->startOfDay(),
            );
        }

        if ((bool) ($criteria['require_email'] ?? false)) {
            $query->whereNotNull('customers.email')->where('customers.email', '!=', '');
        }

        $memberIds = $query->pluck('customers.id')->map(static fn ($id): int => (int) $id)->all();

        $segment->customers()->sync($memberIds);
        $segment->forceFill(['last_refreshed_at' => Carbon::now()])->save();

        return count($memberIds);
    }
}
