<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * ProductVariant model for product variations (size/color combinations, SKU-specific data).
 *
 * @property int|string|null $created_by
 */
class ProductVariant extends Model
{
    use LogsActivity;

    protected $fillable = [
        'product_id',
        'category_id',
        'brand_id',
        'sku',
        'barcode',
        'price',
        'stock_quantity',
        'low_stock_threshold',
        'is_active',
        'weight',
        'dimensions',
    ];

    // Track variant changes for the audit trail.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('catalogue.product_variants')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        // Record the acting admin, only when someone is actually authenticated.
        static::creating(function (ProductVariant $variant): void {
            $variant->created_by = $variant->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    // BelongsTo relationship to the product.
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // BelongsTo relationship to the category.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // BelongsTo relationship to the brand.
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    // HasMany relationship to merchant products/listings using this variant.
    public function merchantProducts(): HasMany
    {
        return $this->hasMany(MerchantProduct::class, 'variant_id');
    }

    // BelongsTo relationship to the user who created this variant.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Getter for the variant's image URL (falls back to product image).
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->product->image_url ?? null,
        );
    }
}
