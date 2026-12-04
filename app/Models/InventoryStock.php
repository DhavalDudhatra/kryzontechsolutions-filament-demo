<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class InventoryStock extends Model
{
    use LogsActivity;

    protected $table = 'inventory_stocks';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity',
        'reserved_quantity',
        'available_quantity',
        'cost_price',
        'last_cost_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'reserved_quantity' => 'integer',
        'available_quantity' => 'integer',
        'cost_price' => 'decimal:2',
        'last_cost_price' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('inventory.stock_levels')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::updating(function (InventoryStock $stock): bool {
            // Prevent direct updates to quantity - use stock movements instead
            return false;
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
     * Reserve stock for an order.
     * Returns true if reservation successful, false if insufficient stock.
     */
    public function reserveStock(int $quantity, ?int $orderId = null, string $orderType = 'purchase_order'): bool
    {
        if ($this->available_quantity < $quantity) {
            return false;
        }

        // Use update with increment/decrement pattern for safety
        $reserved = $this->increment('reserved_quantity', $quantity);
        $this->decrement('quantity', $quantity);
        $this->decrement('available_quantity', $quantity);

        // Record the reservation as a stock movement
        $this->recordStockMovement(
            type: 'reserve',
            quantity: $quantity,
            referenceType: get_class($this),
            referenceId: $this->id,
            notes: "Reserved for {$orderType} #{$orderId}"
        );

        return true;
    }

    /**
     * Release a stock reservation.
     */
    public function releaseReservation(int $quantity): void
    {
        $this->decrement('reserved_quantity', $quantity);
        $this->increment('quantity', $quantity);
        $this->increment('available_quantity', $quantity);

        $this->recordStockMovement(
            type: 'release_reservation',
            quantity: $quantity,
            referenceType: get_class($this),
            referenceId: $this->id,
            notes: 'Released reservation'
        );
    }

    /**
     * Add stock via a stock movement/adjustment.
     */
    public function addStock(int $quantity, string $notes = ''): void
    {
        $this->increment('quantity', $quantity);
        $this->increment('available_quantity', $quantity);

        $this->recordStockMovement(
            type: 'adjust',
            quantity: $quantity,
            referenceType: get_class($this),
            referenceId: $this->id,
            notes: $notes
        );
    }

    /**
     * Remove stock via a stock movement/adjustment.
     * Prevents negative stock.
     */
    public function removeStock(int $quantity, string $notes = ''): bool
    {
        if ($this->available_quantity < $quantity) {
            return false;
        }

        $this->decrement('quantity', $quantity);
        $this->decrement('available_quantity', $quantity);

        $this->recordStockMovement(
            type: 'issue',
            quantity: $quantity,
            referenceType: get_class($this),
            referenceId: $this->id,
            notes: $notes
        );

        return true;
    }

    /**
     * Record a stock movement audit entry.
     */
    protected function recordStockMovement(string $type, int $quantity, string $referenceType, int $referenceId, string $notes = ''): void
    {
        // Use the existing StockMovement model for audit trail
        // But we need to be careful about the reference setup
        $movement = new StockMovement;
        $movement->product_id = $this->product_id;
        $movement->warehouse_id = $this->warehouse_id;
        $movement->type = $type;
        $movement->quantity = $quantity;
        $movement->reference_type = $referenceType;
        $movement->reference_id = $referenceId;
        $movement->notes = $notes;
        $movement->created_by = $this->created_by;
        $movement->save();
    }
}
