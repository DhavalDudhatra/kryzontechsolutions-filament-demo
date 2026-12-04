<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class CarrierConfiguration extends Model
{
    use LogsActivity;

    protected $fillable = [
        'merchant_id',
        'carrier_name',
        'provider',
        'base_url',
        'api_key',
        'client_id',
        'is_active',
    ];

    protected $hidden = ['api_key', 'client_id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable(['merchant_id', 'carrier_name', 'provider', 'base_url', 'is_active'])->useLogName('shipping.carrier_configs')->logOnlyDirty()->dontLogEmptyChanges();
    }

    /** @return BelongsTo<Merchant, $this> */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
