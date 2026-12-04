<?php

namespace App\Services\Accounting;

use App\Models\CurrencyConversionRecord;
use Carbon\Carbon;
use InvalidArgumentException;

class CurrencyConversionService
{
    public function record(string $from, string $to, float $rate, string $source = 'manual', ?string $effectiveAt = null): CurrencyConversionRecord
    {
        if ($from === $to || $rate <= 0) {
            throw new InvalidArgumentException('Currency conversion must use different currencies and a positive rate.');
        }

        return CurrencyConversionRecord::create([
            'from_currency' => strtoupper($from),
            'to_currency' => strtoupper($to),
            'rate' => $rate,
            'effective_at' => $effectiveAt ?? now()->toDateString(),
            'source' => $source,
        ]);
    }

    public function findLatest(string $from, string $to, ?Carbon $onOrBefore = null): ?CurrencyConversionRecord
    {
        $query = CurrencyConversionRecord::where('from_currency', strtoupper($from))
            ->where('to_currency', strtoupper($to));

        if ($onOrBefore) {
            $query->where('effective_at', '<=', $onOrBefore->toDateString());
        }

        return $query->orderByDesc('effective_at')->first();
    }

    public function convert(float $amount, string $from, string $to, ?Carbon $onOrBefore = null): float
    {
        $rate = $this->findLatest($from, $to, $onOrBefore);
        if ($rate === null) {
            return $amount;
        }

        return round($amount * (float) $rate->rate, 2);
    }
}
