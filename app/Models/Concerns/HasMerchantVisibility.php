<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Restricts merchant-owned records for seller users while keeping admin/staff visibility global. */
trait HasMerchantVisibility
{
    /** @return BelongsTo<Merchant, $this> */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (! $user instanceof User || $user->hasAnyRole(['super_admin', 'admin', 'staff'])) {
            return $query;
        }

        return $query->where(
            $query->getModel()->qualifyColumn('merchant_id'),
            $user->isSeller() ? ($user->primaryMerchant?->id ?? 0) : 0,
        );
    }
}
