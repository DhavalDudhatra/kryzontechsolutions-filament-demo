<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ShippingRate extends Model
{
    use LogsActivity;

    protected $fillable = [
        'shipping_method_id',
        'shipping_zone_id',
        'from_country',
        'from_postcode',
        'to_country',
        'to_postcode',
        'base_rate',
        'free_rate_after',
        'rate_per_unit',
        'min_order_value',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_rate' => 'decimal:2',
            'free_rate_after' => 'decimal:2',
            'rate_per_unit' => 'decimal:2',
            'min_order_value' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('shipping.rates')->logOnlyDirty()->dontLogEmptyChanges();
    }

    /** @return BelongsTo<ShippingMethod, $this> */
    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class, 'shipping_method_id');
    }

    /** @return BelongsTo<ShippingZone, $this> */
    public function shippingZone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class, 'shipping_zone_id');
    }

    /** @param array<string, mixed> $data */
    public static function matches(array $data): bool
    {
        return self::query()->where([
            'shipping_method_id' => $data['shipping_method_id'] ?? null,
            'shipping_zone_id' => $data['shipping_zone_id'] ?? null,
            'from_country' => $data['from_country'] ?? null,
            'to_country' => $data['to_country'] ?? null,
        ])->exists();
    }

    /** @param array<string, mixed> $data */
    public static function forZip(self $model, array $data): bool
    {
        return collect([$data['from_postcode'] ?? null, $data['to_postcode'] ?? null])
            ->every(fn ($postcode) => $postcode === null || self::postcodeMatches($model, (string) $postcode));
    }

    private static function postcodeMatches(self $rate, string $postcode): bool
    {
        if ($rate->from_postcode && $rate->from_postcode !== $postcode) {
            return false;
        }
        if ($rate->to_postcode && $rate->to_postcode !== $postcode) {
            return false;
        }

        return true;
    }
}
