<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class LegalEntity extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'registration_number',
        'legal_form',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'tax_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'registration_number', 'legal_form', 'address', 'city', 'state', 'postal_code', 'country', 'tax_id', 'is_active'])
            ->useLogName('commerce.legal_entities')
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function merchants(): HasMany
    {
        return $this->hasMany(Merchant::class, 'id', 'merchant_id');
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
