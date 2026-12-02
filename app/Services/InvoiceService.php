<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderInvoice;
use App\Models\OrderPayment;
use App\Models\Quotation;
use App\Models\Tenant;
use DomainException;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    /** Create an invoice for a delivered order, using the accepted price */
    public function createForOrder(Order $order, int $dueDays, float $discount = 0.0, ?string $notes = null): OrderInvoice
    {
        return DB::transaction(function () use ($order, $dueDays, $discount, $notes) {
            // Lock the tenant row so invoice numbers are never duplicated
            Tenant::whereKey($order->tenant_id)->lockForUpdate()->first();

            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $order->load('items');

            if ($order->status !== 'delivered') {
                throw new DomainException('Only delivered orders can be invoiced.');
            }

            if (OrderInvoice::where('order_id', $order->id)->where('status', '!=', 'cancelled')->exists()) {
                throw new DomainException('This order already has an invoice.');
            }

            $gross = round((float) $order->total_amount, 2);

            if ($gross <= 0) {
                throw new DomainException('This order has no accepted price.');
            }

            $discount = round($discount, 2);

            if ($discount < 0 || $discount > $gross) {
                throw new DomainException('The discount must be between 0 and the order total.');
            }

            // Tax and direct cost come from the accepted quotation
            $quote = Quotation::where('order_id', $order->id)->where('status', 'accepted')->first();

            $factor = ($quote && (float) $quote->calculated_total > 0)
                ? (float) $quote->final_total / (float) $quote->calculated_total
                : 1.0;

            $tax = $quote ? round((float) $quote->tax_amount * $factor, 2) : 0.0;
            $cost = $quote ? round((float) $quote->subtotal, 2) : 0.0;

            $subtotal = round($gross - $tax, 2);
            $total = round($subtotal + $tax - $discount, 2);

            $year = now()->year;
            $sequence = OrderInvoice::where('tenant_id', $order->tenant_id)
                ->whereYear('issue_date', $year)->count() + 1;
            $number = 'INV-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            $lines = $order->items->map(fn ($i) => [
                'product_name' => $i->product_name,
                'quantity' => (int) $i->quantity,
                'unit_price' => (float) $i->unit_price,
                'total_price' => (float) $i->total_price,
            ])->values()->all();

            return OrderInvoice::create([
                'tenant_id' => $order->tenant_id,
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'invoice_number' => $number,
                'issue_date' => today()->toDateString(),
                'due_date' => today()->addDays($dueDays)->toDateString(),
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'discount' => $discount,
                'total' => $total,
                'paid_amount' => 0,
                'cost_amount' => $cost,
                'status' => $total <= 0 ? 'paid' : 'issued',
                'lines' => $lines,
                'notes' => $notes,
                'created_by' => auth()->id(),
            ]);

                 Audit::log('invoice.created', $invoice, "Invoice {$invoice->invoice_number} created for {$order->order_number}: ৳" . number_format($total, 2), [
                'discount' => $discount,
                'due_date' => $invoice->due_date->toDateString(),
            ]);

            return $invoice;
        });
    }

    /**
     * Record a payment. Safe against double submit:
     * the same idempotency key returns the payment already saved.
     */
    public function recordPayment(
        OrderInvoice $invoice,
        float $amount,
        string $method,
        ?string $reference,
        string $idempotencyKey,
        string $paidAt,
        ?string $notes
    ): OrderPayment {
        return DB::transaction(function () use ($invoice, $amount, $method, $reference, $idempotencyKey, $paidAt, $notes) {
            $invoice = OrderInvoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            $existing = OrderPayment::where('tenant_id', $invoice->tenant_id)
                ->where('idempotency_key', $idempotencyKey)->first();

            if ($existing) {
                return $existing;
            }

            if (in_array($invoice->status, ['paid', 'cancelled'], true)) {
                throw new DomainException("This invoice is already {$invoice->status}.");
            }

            $amount = round($amount, 2);

            if ($amount <= 0) {
                throw new DomainException('The amount must be greater than zero.');
            }

            if ($amount > $invoice->balance() + 0.001) {
                throw new DomainException('The payment is more than the balance due (৳' . number_format($invoice->balance(), 2) . ').');
            }

            if ($reference && OrderPayment::where('tenant_id', $invoice->tenant_id)
                ->where('method', $method)->where('reference', $reference)->exists()) {
                throw new DomainException('A payment with this reference was already recorded.');
            }

            $payment = OrderPayment::create([
                'tenant_id' => $invoice->tenant_id,
                'order_invoice_id' => $invoice->id,
                'amount' => $amount,
                'method' => $method,
                'reference' => $reference ?: null,
                'idempotency_key' => $idempotencyKey,
                'paid_at' => $paidAt,
                'notes' => $notes,
                'recorded_by' => auth()->id(),
            ]);

            $paid = round((float) $invoice->paid_amount + $amount, 2);

            $invoice->update([
                'paid_amount' => $paid,
                'status' => $paid >= (float) $invoice->total - 0.001 ? 'paid' : 'partially_paid',
            ]);

                 Audit::log('payment.recorded', $payment, "Payment ৳" . number_format($amount, 2) . " ({$method}) on {$invoice->invoice_number}", [
                'reference' => $reference,
                'balance_after' => $invoice->balance(),
            ]);

            return $payment;
        });
    }

    /** Void an invoice that has no payments, so a corrected one can be issued */
    public function void(OrderInvoice $invoice, string $reason): OrderInvoice
    {
        return DB::transaction(function () use ($invoice, $reason) {
            $invoice = OrderInvoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            if ($invoice->status === 'cancelled') {
                throw new DomainException('This invoice is already voided.');
            }

            if ((float) $invoice->paid_amount > 0) {
                throw new DomainException('An invoice with payments cannot be voided.');
            }

            $invoice->update([
                'status' => 'cancelled',
                'void_reason' => $reason,
                'voided_at' => now(),
            ]);
             Audit::log('invoice.voided', $invoice, "Invoice {$invoice->invoice_number} voided: {$reason}");

            return $invoice;
        });
    }
}