<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Invoice generation from orders and payment recording.
 * One invoice per order; overpayment is rejected.
 */
class InvoiceService
{
    public function generateFromOrder(Order $order, ?Customer $customer = null): Invoice
    {
        return DB::transaction(function () use ($order, $customer): Invoice {
            $order = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();

            if ($order->invoice()->exists()) {
                throw new InvalidArgumentException("Order {$order->order_number} already has an invoice.");
            }

            $invoice = Invoice::create([
                'invoice_number' => 'INV-'.now()->format('Ymd').'-'.Str::ulid(),
                'order_id' => $order->id,
                'customer_id' => $customer?->id,
                'status' => Invoice::STATUS_ISSUED,
                'subtotal' => $order->subtotal,
                'shipping_amount' => $order->shipping_amount,
                'total_amount' => $order->total_amount,
                'paid_amount' => 0,
                'balance_due' => $order->total_amount,
            ]);

            foreach ($order->items as $item) {
                $invoice->items()->create([
                    'product_name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => $item->line_subtotal,
                ]);
            }

            return $invoice->load('items');
        });
    }

    public function recordPayment(Invoice $invoice, float|int|string $amount, string $method = 'upi', ?string $idempotencyKey = null): void
    {
        $amount = (float) $amount;
        $idempotencyKey = filled($idempotencyKey) ? (string) $idempotencyKey : null;

        DB::transaction(function () use ($invoice, $amount, $method, $idempotencyKey): void {
            $invoice = $invoice->lockForUpdate()->findOrFail($invoice->id);

            if ($idempotencyKey !== null && $invoice->payments()->where('idempotency_key', $idempotencyKey)->exists()) {
                return;
            }

            if ($amount <= 0) {
                throw new InvalidArgumentException('Payment amount must be positive.');
            }

            if ($amount > (float) $invoice->balance_due) {
                throw new InvalidArgumentException("Payment {$amount} exceeds balance due {$invoice->balance_due}.");
            }

            $payment = $invoice->payments()->create([
                'amount' => $amount,
                'method' => $method,
                'idempotency_key' => $idempotencyKey,
            ]);

            $cash = AccountingService::findByCode('1000');
            $ar = AccountingService::findByCode('1100');

            if ($cash && $ar) {
                app(AccountingService::class)->postEntry(
                    "Invoice payment {$invoice->invoice_number}",
                    [
                        ['account_id' => $cash->id, 'debit' => $amount, 'credit' => 0],
                        ['account_id' => $ar->id, 'debit' => 0, 'credit' => $amount],
                    ],
                    $payment
                );
            }

            $paid = (float) $invoice->payments()->sum('amount');
            $balance = round((float) $invoice->total_amount - $paid, 2);

            $invoice->update([
                'paid_amount' => $paid,
                'balance_due' => $balance,
                'status' => $balance <= 0 ? Invoice::STATUS_PAID : Invoice::STATUS_PARTIALLY_PAID,
            ]);
        });
    }
}
