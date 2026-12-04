<?php

namespace App\Services\Accounting;

use App\Models\BankAccount;
use App\Models\BankTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BankTransactionService
{
    public function record(BankAccount $account, array $attributes): BankTransaction
    {
        return DB::transaction(function () use ($account, $attributes): BankTransaction {
            $transaction = $account->transactions()->create([
                'legal_entity_id' => $attributes['legal_entity_id'] ?? $account->legal_entity_id,
                'transaction_reference' => $attributes['transaction_reference'],
                'transaction_date' => $attributes['transaction_date'] ?? now()->toDateString(),
                'description' => $attributes['description'] ?? '',
                'amount' => $attributes['amount'],
                'direction' => $attributes['direction'] ?? 'credit',
                'status' => 'pending',
            ]);

            return $transaction;
        });
    }

    public function apply(BankTransaction $transaction): void
    {
        if ($transaction->status !== 'pending') {
            throw new \InvalidArgumentException('Bank transaction is not pending reconciliation.');
        }

        $transaction->update([
            'status' => 'reconciled',
        ]);
    }

    /** @return Collection<int, BankTransaction> */
    public function unreconciled(BankAccount $account): Collection
    {
        return $account->transactions()->where('status', 'pending')->get();
    }

    public function totalUnreconciled(BankAccount $account): float
    {
        return (float) $account->transactions()->where('status', 'pending')->sum('amount');
    }

    public function appliedToJournal(BankAccount $account): float
    {
        return (float) $account->transactions()->where('status', 'reconciled')->sum('amount');
    }
}
