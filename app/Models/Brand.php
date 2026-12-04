<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Brand model for product branding and identification.
 *
 * @property int|string|null $created_by
 */
class Brand extends Model
{
    use LogsActivity;

    protected $fillable = ['name', 'slug', 'logo', 'color', 'is_active'];

    // Track brand changes for the audit trail.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('catalogue.brands')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        // Record the acting admin, only when someone is actually authenticated.
        static::creating(function (Brand $brand): void {
            $brand->created_by = $brand->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    // BelongsTo relationship to the user who created this brand.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // HasMany relationship to products from this brand.
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Getter for the brand's logo URL.
    protected function logoUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->logo ? asset('storage/brands/'.$this->logo) : null,
        );
    }
}
