<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Merchant extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'tax_number',
        'currency',
        'is_platform_merchant',
        'is_active',
    ];

    protected $casts = [
        'is_platform_merchant' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'tax_number', 'is_platform_merchant', 'is_active'])
            ->useLogName('commerce.merchants')
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id', 'user_id');
    }

    public function isPlatformMerchant(): bool
    {
        return (bool) $this->is_platform_merchant;
    }

    public function isExternalSeller(): bool
    {
        return ! $this->is_platform_merchant;
    }

    /** @return HasMany<CustomerSegment, $this> */
    public function customerSegments(): HasMany
    {
        return $this->hasMany(CustomerSegment::class);
    }

    /** @return HasMany<CustomerInteraction, $this> */
    public function customerInteractions(): HasMany
    {
        return $this->hasMany(CustomerInteraction::class);
    }

    /** @return HasMany<SupportTicket, $this> */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    /** @return HasMany<SellerNotification, $this> */
    public function sellerNotifications(): HasMany
    {
        return $this->hasMany(SellerNotification::class);
    }
}
