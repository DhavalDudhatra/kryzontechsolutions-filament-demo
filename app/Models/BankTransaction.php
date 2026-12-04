<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankTransaction extends Model
{
    protected $fillable = ['bank_account_id', 'legal_entity_id', 'transaction_reference', 'transaction_date', 'description', 'amount', 'direction', 'status'];

    protected $casts = ['amount' => 'decimal:2', 'transaction_date' => 'date'];

    /** @return BelongsTo<BankAccount, $this> */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function isCredit(): bool
    {
        return $this->direction === 'credit';
    }

    public function signedAmount(): float
    {
        return $this->isCredit() ? (float) $this->amount : -(float) $this->amount;
    }
}
