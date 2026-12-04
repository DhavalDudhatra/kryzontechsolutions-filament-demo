<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * ProductAttributeValue model for individual attribute values (e.g., "Red", "Large", "Cotton").
 *
 * @property int|string|null $created_by
 */
class ProductAttributeValue extends Model
{
    use LogsActivity;

    protected $fillable = ['attribute_id', 'name', 'value', 'color', 'is_default'];

    // Track value changes for the audit trail.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('catalogue.product_attribute_values')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        // Record the acting admin, only when someone is actually authenticated.
        static::creating(function (ProductAttributeValue $value): void {
            $value->created_by = $value->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    // BelongsTo relationship to the parent attribute.
    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class, 'attribute_id');
    }

    // BelongsTo relationship to the user who created this value.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
