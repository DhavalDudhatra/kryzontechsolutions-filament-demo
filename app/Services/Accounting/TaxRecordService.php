<?php

namespace App\Services\Accounting;

use App\Models\LegalEntity;
use App\Models\TaxRecord;
use InvalidArgumentException;

class TaxRecordService
{
    public function record(LegalEntity $entity, array $attributes): TaxRecord
    {
        if (blank($attributes['tax_jurisdiction'] ?? null) || blank($attributes['tax_type'] ?? null)) {
            throw new InvalidArgumentException('Tax records require jurisdiction and type.');
        }

        return TaxRecord::create([
            'legal_entity_id' => $entity->id,
            'tax_jurisdiction' => $attributes['tax_jurisdiction'],
            'tax_type' => $attributes['tax_type'],
            'tax_period_start' => $attributes['tax_period_start'] ?? now()->startOfMonth()->toDateString(),
            'tax_period_end' => $attributes['tax_period_end'] ?? now()->endOfMonth()->toDateString(),
            'taxable_amount' => $attributes['taxable_amount'] ?? 0,
            'tax_amount' => $attributes['tax_amount'] ?? 0,
            'tax_rate' => $attributes['tax_rate'] ?? 0,
            'status' => 'recorded',
        ]);
    }
}
