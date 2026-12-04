<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'unit_price',
        'line_subtotal',
        'is_reserved',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'quantity' => 'integer',
        'is_reserved' => 'boolean',
        'unit_price' => 'decimal:2',
        'line_subtotal' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reserveStock(): void
    {
        if ($this->product && $this->product->stock_quantity >= $this->quantity) {
            $this->product->decrement('stock_quantity', $this->quantity);
            $this->update(['is_reserved' => true]);
        }
    }

    public function releaseStock(): void
    {
        if ($this->product) {
            $this->product->increment('stock_quantity', $this->quantity);
            $this->update(['is_reserved' => false]);
        }
    }
}