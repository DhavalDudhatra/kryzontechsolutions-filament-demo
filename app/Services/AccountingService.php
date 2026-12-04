<?php

namespace App\Services;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\LegalEntity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Double-entry bookkeeping. Every entry must balance (debits = credits)
 * or it is rejected — there is no unbalanced posting path.
 */
class AccountingService
{
    /**
     * @param  list<array{account_id:int, debit:float|int|string, credit:float|int|string}>  $lines
     */
    public function postEntry(string $description, array $lines, ?Model $reference = null): JournalEntry
    {
        $debits = collect($lines)->sum(fn (array $line) => (float) $line['debit']);
        $credits = collect($lines)->sum(fn (array $line) => (float) $line['credit']);

        if (count($lines) < 2 || abs($debits - $credits) > 0.005) {
            throw new InvalidArgumentException("Journal entry '{$description}' is unbalanced: debits {$debits}, credits {$credits}.");
        }

        return DB::transaction(function () use ($description, $lines, $reference): JournalEntry {
            $entry = JournalEntry::create([
                'entry_number' => 'JE-'.now()->format('Ymd').'-'.Str::ulid(),
                'description' => $description,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'legal_entity_id' => $reference instanceof LegalEntity ? $reference->getKey() : null,
                'posted_at' => now(),
                'posted_by' => Auth::id(),
            ]);

            foreach ($lines as $line) {
                $entry->lines()->create([
                    'account_id' => $line['account_id'],
                    'debit' => $line['debit'],
                    'credit' => $line['credit'],
                ]);
            }

            return $entry->load('lines');
        });
    }

    /** Debit-positive balance: sum(debits) - sum(credits). */
    public function balance(Account $account): float
    {
        $debits = (float) $account->journalLines()->sum('debit');
        $credits = (float) $account->journalLines()->sum('credit');

        return round($debits - $credits, 2);
    }

    public static function findByCode(string $code): ?Account
    {
        return Account::where('code', $code)->first();
    }
}
