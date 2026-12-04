<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class StockReservation extends Model
{
    use LogsActivity;

    protected $table = 'stock_reservations';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity',
        'order_type',
        'order_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'order_id' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('inventory.reservations')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::creating(function (StockReservation $reservation): void {
            $reservation->created_by = $reservation->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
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
        return $belongsTo(Warehouse::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if sufficient stock is available for this reservation.
     */
    public function canFulfill(): bool
    {
        $stock = $this->product->inventoryStock($this->warehouse_id);

        return $stock?->available_quantity >= $this->quantity ?? false;
    }

    /**
     * Apply this reservation (deduct from available stock).
     * Returns true if successful.
     */
    public function apply(): bool
    {
        $stock = $this->product->inventoryStock($this->warehouse_id);
        if (! $stock || $stock->available_quantity < $this->quantity) {
            return false;
        }

        $stock->decrement('available_quantity', $this->quantity);
        $stock->increment('reserved_quantity', $this->quantity);

        // Record the reservation movement
        $stock->recordStockMovement(
            type: 'reserve',
            quantity: $this->quantity,
            referenceType: StockReservation::class,
            referenceId: $this->id,
            notes: "Reservation applied for order #{$this->order_id}"
        );

        return true;
    }

    /**
     * Cancel this reservation (release back to available stock).
     */
    public function cancel(): bool
    {
        $stock = $this->product->inventoryStock($this->warehouse_id);
        if (! $stock) {
            return false;
        }

        $stock->increment('available_quantity', $this->quantity);
        $stock->decrement('reserved_quantity', $this->quantity);

        // Record the release movement
        $stock->recordStockMovement(
            type: 'release_reservation',
            quantity: $this->quantity,
            referenceType: StockReservation::class,
            referenceId: $this->id,
            notes: "Reservation cancelled #{$this->order_id}"
        );

        return true;
    }
}
