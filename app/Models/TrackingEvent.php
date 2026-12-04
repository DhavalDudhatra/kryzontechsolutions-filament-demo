<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingEvent extends Model
{
    protected $fillable = ['tracking_number_id', 'event_type', 'description', 'data', 'occurred_at'];

    protected $casts = ['occurred_at' => 'datetime'];

    /** @return BelongsTo<TrackingNumber, $this> */
    public function trackingNumber(): BelongsTo
    {
        return $this->belongsTo(TrackingNumber::class, 'tracking_number_id');
    }
}
