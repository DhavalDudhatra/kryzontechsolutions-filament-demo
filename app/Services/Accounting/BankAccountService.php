<?php

namespace App\Services\Accounting;

use App\Models\BankAccount;

class BankAccountService
{
    public function balance(BankAccount $account): float
    {
        return (float) $account->balance;
    }

    public function refreshBalance(BankAccount $account): void
    {
        $account->forceFill(['balance' => $account->transactions()->sum('amount')])->save();
    }
}
