<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CustomerInteractionType;
use App\Models\Concerns\HasMerchantVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerInteraction extends Model
{
    use HasMerchantVisibility;

    protected $fillable = [
        'customer_id',
        'merchant_id',
        'user_id',
        'type',
        'subject',
        'notes',
        'occurred_at',
    ];

    protected $casts = [
        'type' => CustomerInteractionType::class,
        'occurred_at' => 'datetime',
    ];

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
