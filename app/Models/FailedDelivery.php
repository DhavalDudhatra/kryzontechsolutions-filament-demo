<?php

namespace App\Models;

use App\Enums\FailedDeliveryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FailedDelivery extends Model
{
    protected $fillable = ['shipment_id', 'tracking_code', 'reason', 'status', 'retry_count', 'next_retry_at', 'attempt_log'];

    protected $casts = [
        'status' => FailedDeliveryStatus::class,
        'retry_count' => 'integer',
        'next_retry_at' => 'datetime',
    ];

    /** @return BelongsTo<Shipment, $this> */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
