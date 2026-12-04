<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * MerchantProduct model representing a merchant's sellable listing of a product/variant.
 * Separates global product catalog from merchant-specific sellable listings.
 *
 * @property int|string|null $created_by
 */
class MerchantProduct extends Model
{
    use LogsActivity;

    protected $fillable = [
        'merchant_id',
        'product_id',
        'variant_id',
        'merchant_sku',
        'merchant_price',
        'compare_at_price',
        'is_pricing_customizable',
        'market_price_adjustment',
        'market_id',
        'status',
        'approval_type',
        'inventory_quantity',
        'inventory_manage',
    ];

    // Track merchant product changes for the audit trail.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable([
                'merchant_sku',
                'merchant_price',
                'compare_at_price',
                'market_price_adjustment',
                'status',
                'inventory_quantity',
            ])
            ->useLogName('commerce.merchant_products')
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        // Record the acting admin, only when someone is actually authenticated.
        static::creating(function (MerchantProduct $merchantProduct): void {
            $merchantProduct->created_by = $merchantProduct->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    // BelongsTo relationship to the merchant.
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    // BelongsTo relationship to the product (global catalog).
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // BelongsTo relationship to the variant (optional - can be null for platform products).
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    // BelongsTo relationship to the market (optional).
    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class, 'market_id');
    }

    // BelongsTo relationship to the user who created this listing.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scope to filter by status.
    public function scopeByStatus($query, $status): Builder
    {
        return $query->where('status', $status);
    }

    // Scope to filter by merchant.
    public function scopeByMerchant($query, $merchantId): Builder
    {
        return $query->where('merchant_id', $merchantId);
    }

    // Scope to filter by market.
    public function scopeByMarket($query, $marketId): Builder
    {
        return $query->where('market_id', $marketId);
    }

    // Check if the listing is approved.
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    // Check if the listing is pending approval.
    public function isPendingApproval(): bool
    {
        return $this->status === 'pending_approval';
    }

    // Check if the listing is a draft.
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    // Getter for the display price (considers market adjustments).
    protected function displayPrice(): Attribute
    {
        return Attribute::make(
            get: fn (): ?float => $this->merchant_price + ($this->market_price_adjustment ?? 0),
        );
    }

    // Getter for the merchant SKU.
    protected function merchantSku(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->merchant_sku,
        );
    }
}
