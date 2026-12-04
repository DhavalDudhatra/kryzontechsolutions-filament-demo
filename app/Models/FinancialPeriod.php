<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialPeriod extends Model
{
    protected $fillable = ['legal_entity_id', 'period_number', 'start_date', 'end_date', 'status', 'is_active', 'closed_at'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'closed_at' => 'date', 'is_active' => 'boolean'];

    /** @return BelongsTo<LegalEntity, $this> */
    public function legalEntity(): BelongsTo
    {
        return $this->belongsTo(LegalEntity::class);
    }
}
