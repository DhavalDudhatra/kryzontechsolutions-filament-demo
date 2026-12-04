<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Market extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'code', 'currency', 'is_active'])
            ->useLogName('commerce.markets')
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function countries(): HasMany
    {
        return $this->hasMany(Country::class);
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
