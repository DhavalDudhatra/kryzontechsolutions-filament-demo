<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Balanced journal entry header.
 *
 * @property int|string|null $created_by
 */
class JournalEntry extends Model
{
    use LogsActivity;

    protected $fillable = ['entry_number', 'description', 'reference_type', 'reference_id', 'legal_entity_id', 'posted_at', 'reversed_at', 'reversal_of_id', 'posted_by', 'reversed_by'];

    protected $casts = ['posted_at' => 'datetime', 'reversed_at' => 'datetime'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('accounting.journal_entries')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::creating(function (JournalEntry $entry): void {
            $entry->created_by = $entry->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<JournalLine, $this> */
    public function lines(): HasMany
    {
        return $this->hasMany(JournalLine::class);
    }
}
