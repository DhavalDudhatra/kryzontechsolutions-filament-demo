<?php

namespace App\Models;

use App\Traits\ManagesStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Category model for product categorization, active status, and product relationships.
 * Supports nested/recursive categories via parent_id.
 *
 * @property int|string|null $created_by
 */
class Category extends Model
{
    use LogsActivity, ManagesStorage;

    protected $fillable = ['name', 'description', 'image', 'is_active', 'parent_id', 'slug'];

    // Track category changes for the audit trail.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('catalogue.categories')->logOnlyDirty()->dontLogEmptyChanges();
    }

    // Getter for the category image URL, with the shared catalogue fallback.
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->getImageUrl($this->image, asset('images/no_images.jpeg')),
        );
    }

    protected static function booted(): void
    {
        // Record the acting admin, only when someone is actually authenticated.
        static::creating(function (Category $category): void {
            $category->created_by = $category->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    // BelongsTo relationship to the user who created this category.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Self-referential parent category relationship.
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    // Recursive children categories.
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    // Recursive children (all descendants).
    public function descendants(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->with('descendants');
    }

    // Products in this category and all subcategories.
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Scope query to include only this category and its descendants.
    public function scopeWithTree($query): Builder
    {
        $query->where(function ($query) {
            $query->from('categories')
                ->where('categories.id', $this->id);

            $query->orWhereRaw(
                'FIND_IN_SET(categories.id, (SELECT GROUP_CONCAT(id) FROM categories WHERE parent_id = ?))',
                [$this->id]
            );
        });

        return $query;
    }
}
