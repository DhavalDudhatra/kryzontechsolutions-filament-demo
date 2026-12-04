<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Country extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'currency',
        'is_active',
        'market_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'code', 'currency', 'is_active', 'market_id'])
            ->useLogName('commerce.countries')
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function markets(): HasMany
    {
        return $this->hasMany(Market::class, 'id', 'market_id');
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
