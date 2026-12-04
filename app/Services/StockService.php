<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Single writer for the stock ledger. All stock changes go through here
 * so the balance can never go negative and every movement is auditable.
 */
class StockService
{
    public function recordIn(Product $product, Warehouse $warehouse, int $quantity, ?Model $reference = null, ?int $referenceId = null, ?string $notes = null): StockMovement
    {
        $this->assertPositive($quantity);

        return DB::transaction(function () use ($product, $warehouse, $quantity, $reference, $referenceId, $notes): StockMovement {
            $this->lockProduct($product);

            return $this->record(StockMovementType::In, $product, $warehouse, $quantity, $reference, $referenceId, $notes);
        });
    }

    public function recordOut(Product $product, Warehouse $warehouse, int $quantity, ?Model $reference = null, ?int $referenceId = null, ?string $notes = null): StockMovement
    {
        $this->assertPositive($quantity);

        return DB::transaction(function () use ($product, $warehouse, $quantity, $reference, $referenceId, $notes): StockMovement {
            $this->lockProduct($product);

            $available = $this->balance($product, $warehouse, lock: true);

            if ($quantity > $available) {
                throw new InsufficientStockException("Insufficient stock for product {$product->id} in warehouse {$warehouse->id}: requested {$quantity}, available {$available}.");
            }

            return $this->record(StockMovementType::Out, $product, $warehouse, $quantity, $reference, $referenceId, $notes);
        });
    }

    /** Signed correction: positive adds, negative removes (still never below zero). */
    public function recordAdjust(Product $product, Warehouse $warehouse, int $quantity, ?string $notes = null): StockMovement
    {
        if ($quantity === 0) {
            throw new InvalidArgumentException('Adjustment quantity must not be zero.');
        }

        return DB::transaction(function () use ($product, $warehouse, $quantity, $notes): StockMovement {
            $this->lockProduct($product);

            if ($this->balance($product, $warehouse, lock: true) + $quantity < 0) {
                throw new InsufficientStockException("Adjustment would drive stock below zero for product {$product->id} in warehouse {$warehouse->id}.");
            }

            return $this->record(StockMovementType::Adjust, $product, $warehouse, $quantity, null, null, $notes);
        });
    }

    public function balance(Product $product, Warehouse $warehouse, bool $lock = false): int
    {
        $query = StockMovement::query()->where('product_id', $product->id)->where('warehouse_id', $warehouse->id);

        if ($lock) {
            $query->lockForUpdate();
        }

        return (int) $query->selectRaw("COALESCE(SUM(CASE WHEN type = 'out' THEN -quantity ELSE quantity END), 0) as balance")->value('balance');
    }

    private function lockProduct(Product $product): void
    {
        Product::query()->whereKey($product->getKey())->lockForUpdate()->firstOrFail();
    }

    private function record(StockMovementType $type, Product $product, Warehouse $warehouse, int $quantity, ?Model $reference, ?int $referenceId, ?string $notes): StockMovement
    {
        return StockMovement::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'type' => $type,
            'quantity' => $quantity,
            'reference_type' => $reference?->getMorphClass(),
            'reference_id' => $referenceId ?? $reference?->getKey(),
            'notes' => $notes,
        ]);
    }

    private function assertPositive(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be a positive number.');
        }
    }
}
