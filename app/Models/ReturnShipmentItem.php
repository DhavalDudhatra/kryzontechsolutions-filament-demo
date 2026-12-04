<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnShipmentItem extends Model
{
    protected $fillable = ['return_shipment_id', 'order_item_id', 'quantity', 'received_quantity'];

    protected $casts = [
        'quantity' => 'integer',
        'received_quantity' => 'integer',
    ];

    /** @return BelongsTo<ReturnShipment, $this> */
    public function returnShipment(): BelongsTo
    {
        return $this->belongsTo(ReturnShipment::class);
    }

    /** @return BelongsTo<OrderItem, $this> */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
