<?php

namespace App\Models;

use App\Enums\ReturnItemCondition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRequestItem extends Model
{
    protected $fillable = ['return_request_id', 'order_item_id', 'quantity', 'condition', 'refund_amount', 'original_shipped_quantity'];

    protected $casts = [
        'quantity' => 'integer',
        'condition' => ReturnItemCondition::class,
        'refund_amount' => 'decimal:2',
        'original_shipped_quantity' => 'integer',
    ];

    /** @return BelongsTo<ReturnRequest, $this> */
    public function returnRequest(): BelongsTo
    {
        return $this->belongsTo(ReturnRequest::class);
    }

    /** @return BelongsTo<OrderItem, $this> */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
