<?php

namespace App\Models;

use App\Enums\RefundStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefundWorkflow extends Model
{
    protected $fillable = ['return_request_id', 'status', 'refund_amount', 'refund_type', 'processed_at', 'notes'];

    protected $casts = [
        'status' => RefundStatus::class,
        'refund_amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    /** @return BelongsTo<ReturnRequest, $this> */
    public function returnRequest(): BelongsTo
    {
        return $this->belongsTo(ReturnRequest::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
