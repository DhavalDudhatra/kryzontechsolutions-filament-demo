<?php

namespace App\Models;

use App\Enums\StockMovementType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Immutable stock ledger entry. Movements are never updated or deleted;
 * corrections are posted as new movements.
 *
 * @property int|string|null $created_by
 */
class StockMovement extends Model
{
    use LogsActivity;

    protected $fillable = ['product_id', 'warehouse_id', 'type', 'quantity', 'reference_type', 'reference_id', 'notes'];

    protected $casts = [
        'type' => StockMovementType::class,
        'quantity' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('inventory.stock_movements')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::creating(function (StockMovement $movement): void {
            $movement->created_by = $movement->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });

        static::updating(fn (): bool => false);
        static::deleting(fn (): bool => false);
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

    /** @return MorphTo<Model, $this> */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
