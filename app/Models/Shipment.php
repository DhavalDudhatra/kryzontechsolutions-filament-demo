<?php

namespace App\Models;

use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Shipment extends Model
{
    use LogsActivity;

    protected $fillable = [
        'merchant_id', 'order_id', 'status', 'carrier_reference', 'carrier_tracking_code', 'created_by_user_id',
        'shipping_amount', 'shipped_at', 'delivered_at', 'failed_deliveries_count', 'notes',
    ];

    protected $casts = [
        'status' => ShipmentStatus::class,
        'shipping_amount' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'failed_deliveries_count' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('shipping.shipments')->logOnlyDirty()->dontLogEmptyChanges();
    }

    /** @return BelongsTo<Merchant, $this> */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return HasMany<ShipmentItem, $this> */
    public function shipmentItems(): HasMany
    {
        return $this->hasMany(ShipmentItem::class, 'shipment_id');
    }

    /** @return HasMany<TrackingNumber, $this> */
    public function trackingNumbers(): HasMany
    {
        return $this->hasMany(TrackingNumber::class, 'shipment_id');
    }

    /** @return HasMany<PackageInformation, $this> */
    public function packageInformation(): HasMany
    {
        return $this->hasMany(PackageInformation::class, 'shipment_id');
    }

    /** @return HasOne<ShippingLabel, $this> */
    public function label(): HasOne
    {
        return $this->hasOne(ShippingLabel::class, 'shipment_id');
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /** @return Builder<static> */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '!=', ShipmentStatus::Cancelled);
    }
}
