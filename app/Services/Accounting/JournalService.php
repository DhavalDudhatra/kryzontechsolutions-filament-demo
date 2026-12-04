<?php

namespace App\Services\Accounting;

use App\Models\JournalEntry;
use App\Models\JournalLine;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Posts immutable, balanced journal entries and creates reversal journals.
 */
class JournalService
{
    /** @param list<array{account_id:int, debit:float|int|string, credit:float|int|string}> $lines */
    public function post(array $lines, string $description = ''): JournalEntry
    {
        $this->assertLinesAreBalanced($lines, $description);
        $this->assertFinancialChangesAreAuthorized();

        return DB::transaction(function () use ($lines, $description): JournalEntry {
            $entry = JournalEntry::create([
                'entry_number' => $this->nextEntryNumber(),
                'description' => $description,
                'posted_at' => now(),
                'posted_by' => auth()->id(),
            ]);

            foreach ($lines as $line) {
                $entry->lines()->create([
                    'account_id' => $line['account_id'],
                    'debit' => (float) $line['debit'],
                    'credit' => (float) $line['credit'],
                ]);
            }

            $this->audit($entry, 'posted');

            return $entry;
        });
    }

    public function reverse(JournalEntry $entry): JournalEntry
    {
        if ($entry->reversed_at !== null) {
            throw new InvalidArgumentException("Journal {$entry->entry_number} is already reversed.");
        }

        return DB::transaction(function () use ($entry): JournalEntry {
            $entry = JournalEntry::query()->whereKey($entry->getKey())->lockForUpdate()->firstOrFail();

            if ($entry->reversed_at !== null) {
                throw new InvalidArgumentException("Journal {$entry->entry_number} is already reversed.");
            }

            $reversal = $this->post($this->reversedLines($entry), "Reversal of {$entry->entry_number}");
            $reversal->update(['reversal_of_id' => $entry->id]);
            $entry->update(['reversed_at' => now(), 'reversed_by' => auth()->id()]);

            return $reversal;
        });
    }

    /** @param list<array{account_id:int, debit:float|int|string, credit:float|int|string}> $lines */
    private function assertLinesAreBalanced(array $lines, string $description): void
    {
        if (count($lines) < 2) {
            throw new InvalidArgumentException('Journal entries must have at least two lines.');
        }

        $debits = collect($lines)->sum(fn (array $line) => (float) $line['debit']);
        $credits = collect($lines)->sum(fn (array $line) => (float) $line['credit']);

        if (abs($debits - $credits) > 0.01) {
            throw new InvalidArgumentException("Journal '{$description}' is unbalanced: debits {$debits}, credits {$credits}.");
        }
    }

    /** @return list<array{account_id:int, debit:float, credit:float}> */
    private function reversedLines(JournalEntry $entry): array
    {
        return $entry->lines()->get()->map(fn (JournalLine $line) => [
            'account_id' => $line->account_id,
            'debit' => (float) $line->credit,
            'credit' => (float) $line->debit,
        ])->all();
    }

    private function nextEntryNumber(): string
    {
        return 'JE-'.now()->format('Ymd').'-'.Str::ulid();
    }

    private function audit(JournalEntry $entry, string $action): void
    {
        activity()
            ->performedOn($entry)
            ->causedBy(auth()->user())
            ->withProperties(['action' => $action, 'entry_number' => $entry->entry_number])
            ->log('accounting.journal_entries');
    }

    private function assertFinancialChangesAreAuthorized(): void
    {
        $user = auth()->user();
        if ($user === null) {
            throw new InvalidArgumentException('Financial changes require an authenticated user.');
        }

        $allowed = $user->isAdministrator() || Gate::forUser($user)->allows('manage_accounting');

        if (! $allowed) {
            throw new InvalidArgumentException('User is not authorized to post financial journal entries.');
        }
    }
}
