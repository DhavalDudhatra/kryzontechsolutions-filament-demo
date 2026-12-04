<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasMerchantVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class CustomerSegment extends Model
{
    use HasMerchantVisibility, LogsActivity;

    protected $fillable = [
        'merchant_id',
        'name',
        'slug',
        'description',
        'criteria',
        'is_active',
        'last_refreshed_at',
        'created_by',
    ];

    protected $casts = [
        'criteria' => 'array',
        'is_active' => 'boolean',
        'last_refreshed_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('crm.segments')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::saving(function (CustomerSegment $segment): void {
            $segment->slug = filled($segment->slug) ? Str::slug($segment->slug) : Str::slug($segment->name);
            $segment->created_by = $segment->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    /** @return BelongsToMany<Customer, $this> */
    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'customer_segment', 'segment_id', 'customer_id')->withTimestamps();
    }
}
