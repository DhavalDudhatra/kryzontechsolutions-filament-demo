<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxRecord extends Model
{
    protected $fillable = ['legal_entity_id', 'tax_jurisdiction', 'tax_type', 'tax_period_start', 'tax_period_end', 'taxable_amount', 'tax_amount', 'tax_rate', 'status'];

    protected $casts = ['tax_period_start' => 'date', 'tax_period_end' => 'date', 'taxable_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'tax_rate' => 'decimal:6'];

    /** @return BelongsTo<LegalEntity, $this> */
    public function legalEntity(): BelongsTo
    {
        return $this->belongsTo(LegalEntity::class);
    }
}
