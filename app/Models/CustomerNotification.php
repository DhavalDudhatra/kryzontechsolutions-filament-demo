<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasMerchantVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerNotification extends Model
{
    use HasMerchantVisibility;

    protected $fillable = [
        'customer_id',
        'merchant_id',
        'type',
        'channel',
        'subject',
        'body',
        'status',
        'deduplication_key',
        'sent_at',
        'created_by',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
