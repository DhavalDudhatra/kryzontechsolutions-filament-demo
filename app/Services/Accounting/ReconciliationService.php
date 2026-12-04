<?php

namespace App\Services\Accounting;

use App\Models\BankAccount;
use App\Models\BankReconciliation;
use Illuminate\Support\Facades\DB;

class ReconciliationService
{
    public function create(BankAccount $account, array $attributes): BankReconciliation
    {
        return DB::transaction(function () use ($account, $attributes): BankReconciliation {
            return BankReconciliation::create([
                'bank_account_id' => $account->id,
                'period_date' => $attributes['period_date'] ?? now()->toDateString(),
                'ending_balance' => $attributes['ending_balance'] ?? $account->balance,
                'reconciled_balance' => $attributes['reconciled_balance'] ?? $account->balance,
                'status' => 'open',
            ]);
        });
    }

    public function complete(BankReconciliation $reconciliation): void
    {
        $reconciliation->update(['status' => 'closed']);
    }
}
