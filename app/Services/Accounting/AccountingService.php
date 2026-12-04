<?php

namespace App\Services\Accounting;

use App\Models\Account;
use App\Models\CreditNote;
use App\Models\DebitNote;
use App\Models\SalesInvoice;
use App\Models\SupplierBill;

class AccountingService
{
    public function postSalesInvoice(SalesInvoice $invoice): void
    {
        app(\App\Services\AccountingService::class)->postEntry(
            "Sales invoice {$invoice->invoice_number}",
            [
                ['account_id' => $this->account('4100')->id, 'debit' => 0, 'credit' => $invoice->amount],
                ['account_id' => $this->account('1100')->id, 'debit' => $invoice->amount, 'credit' => 0],
            ],
            $invoice
        );
    }

    public function postSupplierBill(SupplierBill $bill): void
    {
        app(\App\Services\AccountingService::class)->postEntry(
            "Supplier bill {$bill->bill_number}",
            [
                ['account_id' => $this->account('2100')->id, 'debit' => $bill->amount, 'credit' => 0],
                ['account_id' => $this->account('2200')->id, 'debit' => 0, 'credit' => $bill->amount],
            ],
            $bill
        );
    }

    public function postCreditNote(CreditNote $creditNote): void
    {
        app(\App\Services\AccountingService::class)->postEntry(
            "Credit note {$creditNote->credit_note_number}",
            [
                ['account_id' => $this->account('1100')->id, 'debit' => $creditNote->amount, 'credit' => 0],
                ['account_id' => $this->account('4000')->id, 'debit' => 0, 'credit' => $creditNote->amount],
            ],
            $creditNote
        );
    }

    public function postDebitNote(DebitNote $debitNote): void
    {
        app(\App\Services\AccountingService::class)->postEntry(
            "Debit note {$debitNote->debit_note_number}",
            [
                ['account_id' => $this->account('2000')->id, 'debit' => 0, 'credit' => $debitNote->amount],
                ['account_id' => $this->account('2200')->id, 'debit' => $debitNote->amount, 'credit' => 0],
            ],
            $debitNote
        );
    }

    private function account(string $code): Account
    {
        return Account::where('code', $code)->firstOrFail();
    }
}
