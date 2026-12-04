<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankReconciliation extends Model
{
    protected $fillable = ['bank_account_id', 'period_date', 'ending_balance', 'reconciled_balance', 'status', 'difference_note'];

    protected $casts = ['period_date' => 'date', 'ending_balance' => 'decimal:2', 'reconciled_balance' => 'decimal:2'];

    /** @return BelongsTo<BankAccount, $this> */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }
}
