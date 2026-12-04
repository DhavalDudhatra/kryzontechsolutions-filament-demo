<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrackingNumber extends Model
{
    protected $fillable = ['shipment_id', 'tracking_code', 'carrier_name', 'current_status', 'public_url', 'last_updated_at', 'is_public'];

    protected $casts = [
        'last_updated_at' => 'datetime',
        'is_public' => 'boolean',
    ];

    /** @return BelongsTo<Shipment, $this> */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    /** @return HasMany<TrackingEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(TrackingEvent::class, 'tracking_number_id')->orderByDesc('occurred_at')->orderByDesc('id');
    }
}
