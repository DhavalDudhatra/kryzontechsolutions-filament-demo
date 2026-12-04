<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class InvoicePayment extends Model
{
    protected $fillable = ['invoice_id', 'amount', 'method', 'idempotency_key'];

    protected $casts = ['amount' => 'decimal:2'];

    protected static function booted(): void
    {
        static::creating(function (InvoicePayment $payment): void {
            $payment->created_by = $payment->created_by ?? (filled($authId = Auth::id()) ? max(0, (int) $authId) : null);
        });
    }

    /** @return BelongsTo<Invoice, $this> */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
