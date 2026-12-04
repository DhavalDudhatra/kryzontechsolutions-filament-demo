<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ReorderRule extends Model
{
    use LogsActivity;

    protected $table = 'reorder_rules';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'minimum_stock',
        'maximum_stock',
        'reorder_quantity',
        'is_active',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'warehouse_id' => 'integer',
        'minimum_stock' => 'integer',
        'maximum_stock' => 'integer',
        'reorder_quantity' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('inventory.reorder_rules')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::creating(function (ReorderRule $rule): void {
            $rule->created_by = $rule->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** @return BelongsTo<Warehouse, $this> */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if this product at this warehouse needs reordering.
     */
    public function needsReorder(): bool
    {
        $stock = $this->product->inventoryStock($this->warehouse_id ?? $this->product->default_warehouse_id);
        if (! $stock) {
            return false;
        }

        return $stock->available_quantity <= $this->minimum_stock;
    }

    /**
     * Get the recommended reorder quantity.
     */
    public function getRecommendedQuantity(): int
    {
        return $this->reorder_quantity ?: $this->minimum_stock;
    }
}
