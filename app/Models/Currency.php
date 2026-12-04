<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Currency extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'symbol',
        'decimal_places',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'decimal_places' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'code', 'symbol', 'decimal_places', 'is_active'])
            ->useLogName('commerce.currencies')
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class, 'key')->where('key', 'like', 'currency.%');
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
