<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasMerchantVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerNotification extends Model
{
    use HasMerchantVisibility;

    protected $fillable = [
        'merchant_id',
        'user_id',
        'type',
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

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
