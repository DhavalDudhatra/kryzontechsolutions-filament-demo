<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * ProductAttribute model for product customizable attributes (size, color, material, etc.).
 *
 * @property int|string|null $created_by
 */
class ProductAttribute extends Model
{
    use LogsActivity;

    protected $fillable = ['name', 'slug', 'attribute_type', 'is_required', 'is_searchable'];

    // Track attribute changes for the audit trail.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('catalogue.product_attributes')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        // Record the acting admin, only when someone is actually authenticated.
        static::creating(function (ProductAttribute $attribute): void {
            $attribute->created_by = $attribute->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    // BelongsTo relationship to the user who created this attribute.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // HasMany relationship to attribute values.
    public function values(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    // Getter for the attribute's slug URL.
    protected function slugUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->slug ? '/'.$this->slug : null,
        );
    }
}
