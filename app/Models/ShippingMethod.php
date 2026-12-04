<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ShippingMethod extends Model
{
    use LogsActivity;

    protected $fillable = [
        'merchant_id',
        'name',
        'provider',
        'is_active',
        'supports_tracking',
        'tracking_url_prefix',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'supports_tracking' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('shipping.methods')->logOnlyDirty()->dontLogEmptyChanges();
    }

    /** @return BelongsTo<Merchant, $this> */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    /** @return HasMany<ShippingRate, $this> */
    public function rates(): HasMany
    {
        return $this->hasMany(ShippingRate::class);
    }

    /** @return HasMany<Shipment, $this> */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    /** @return HasMany<CarrierConfiguration, $this> */
    public function carrierConfigurations(): HasMany
    {
        return $this->hasMany(CarrierConfiguration::class);
    }
}
