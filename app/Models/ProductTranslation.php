<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * ProductTranslation model for product translations/localization.
 *
 * @property int|string|null $created_by
 */
class ProductTranslation extends Model
{
    use LogsActivity;

    protected $fillable = [
        'product_id',
        'locale',
        'name',
        'description',
        'meta_title',
        'meta_description',
    ];

    // Track translation changes for the audit trail.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('catalogue.product_translations')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        // Record the acting admin, only when someone is actually authenticated.
        static::creating(function (ProductTranslation $translation): void {
            $translation->created_by = $translation->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    // BelongsTo relationship to the product.
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // BelongsTo relationship to the user who created this translation.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Get the locale name for display.
    public function getLocaleName(): string
    {
        $locales = [
            'en' => 'English',
            'es' => 'Spanish',
            'fr' => 'French',
            'de' => 'German',
            'ar' => 'Arabic',
            'zh' => 'Chinese',
            'ja' => 'Japanese',
            'ru' => 'Russian',
        ];

        return $locales[$this->locale] ?? $this->locale;
    }
}
