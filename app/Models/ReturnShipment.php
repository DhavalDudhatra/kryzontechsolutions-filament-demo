<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReturnShipment extends Model
{
    protected $fillable = ['return_request_id', 'status', 'carrier_tracking_code', 'carrier_reference', 'failed_deliveries_count', 'received_at'];

    protected $casts = ['failed_deliveries_count' => 'integer', 'received_at' => 'datetime'];

    /** @return BelongsTo<ReturnRequest, $this> */
    public function returnRequest(): BelongsTo
    {
        return $this->belongsTo(ReturnRequest::class);
    }

    /** @return HasMany<ReturnShipmentItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(ReturnShipmentItem::class, 'return_shipment_id');
    }
}
