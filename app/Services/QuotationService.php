<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\Order;
use App\Models\PricingRule;
use App\Models\Quotation;
use DomainException;
use Illuminate\Support\Facades\DB;

class QuotationService
{
    public const VALID_DAYS = 7;

    /**
     * Generate a new quotation version for a draft or quoted order.
     * Price = (material + printing + finishing) + profit, then tax on top.
     * Only the press responsible team can call this (route middleware).
     */
    public function generate(
        Order $order,
        ?float $overrideTotal = null,
        ?string $overrideReason = null,
        ?string $notes = null
    ): Quotation {
        return DB::transaction(function () use ($order, $overrideTotal, $overrideReason, $notes) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (!in_array($order->status, ['draft', 'quoted'], true)) {
                throw new DomainException('A quotation can only be generated for draft or quoted orders.');
            }

            $order->load('items');

            if ($order->items->isEmpty()) {
                throw new DomainException('This order has no items.');
            }

            $lines = [];
            $subtotal = 0.0;
            $profitTotal = 0.0;
            $taxTotal = 0.0;

            foreach ($order->items as $item) {
                if (!$item->process_type) {
                    throw new DomainException("Item \"{$item->product_name}\" has no printing type.");
                }

                $rule = PricingRule::where('tenant_id', $order->tenant_id)
                    ->where('process_type', $item->process_type)
                    ->where('is_active', true)
                    ->first();

                if (!$rule) {
                    $label = Machine::TYPES[$item->process_type] ?? $item->process_type;
                    throw new DomainException("No active pricing rule for {$label}. Add one under Pricing Rules first.");
                }

                $qty = (int) $item->quantity;
                $material = round($qty * (float) $rule->material_cost, 2);
                $printing = round($qty * (float) $rule->printing_cost, 2);
                $finishing = round($qty * (float) $rule->finishing_cost, 2);
                $base = round($material + $printing + $finishing, 2);
                $profit = round($base * (float) $rule->profit_percent / 100, 2);
                $tax = round(($base + $profit) * (float) $rule->tax_percent / 100, 2);
                $total = round($base + $profit + $tax, 2);

                $lines[] = [
                    'item_id' => $item->id,
                    'product_name' => $item->product_name,
                    'process_type' => $item->process_type,
                    'quantity' => $qty,
                    'material' => $material,
                    'printing' => $printing,
                    'finishing' => $finishing,
                    'base' => $base,
                    'profit_percent' => (float) $rule->profit_percent,
                    'profit' => $profit,
                    'tax_percent' => (float) $rule->tax_percent,
                    'tax' => $tax,
                    'total' => $total,
                ];

                $subtotal += $base;
                $profitTotal += $profit;
                $taxTotal += $tax;
            }

            $calculated = round($subtotal + $profitTotal + $taxTotal, 2);
            $final = $overrideTotal !== null ? round($overrideTotal, 2) : $calculated;

            // Older sent quotations are replaced by the new version
            Quotation::where('order_id', $order->id)
                ->where('status', 'sent')
                ->update(['status' => 'superseded']);

            $version = (int) Quotation::where('order_id', $order->id)->max('version') + 1;

            $quotation = Quotation::create([
                'tenant_id' => $order->tenant_id,
                'order_id' => $order->id,
                'version' => $version,
                'status' => 'sent',
                'subtotal' => round($subtotal, 2),
                'profit_amount' => round($profitTotal, 2),
                'tax_amount' => round($taxTotal, 2),
                'calculated_total' => $calculated,
                'final_total' => $final,
                'override_reason' => $overrideTotal !== null ? $overrideReason : null,
                'breakdown' => ['lines' => $lines],
                'valid_until' => now()->addDays(self::VALID_DAYS)->toDateString(),
                'notes' => $notes,
                'created_by' => auth()->id(),
            ]);

            $order->update([
                'status' => 'quoted',
                'total_amount' => $final,
            ]);
                Audit::log('quotation.generated', $quotation, "Quotation v{$version} for {$order->order_number}: ৳" . number_format($final, 2), [
                'calculated_total' => $calculated,
                'final_total' => $final,
                'override_reason' => $overrideTotal !== null ? $overrideReason : null,
            ]);

            return $quotation;
        });
    }

    /**
     * Accept a quotation: prices are written to the order items
     * and the order becomes confirmed.
     */
    public function accept(Quotation $quotation): Quotation
    {
        return DB::transaction(function () use ($quotation) {
            $quotation = Quotation::whereKey($quotation->id)->lockForUpdate()->firstOrFail();
            $order = Order::whereKey($quotation->order_id)->lockForUpdate()->firstOrFail();

            if ($quotation->status !== 'sent' || $order->status !== 'quoted') {
                throw new DomainException('Only the latest sent quotation of a quoted order can be accepted.');
            }

            if ($quotation->isExpired()) {
                throw new DomainException('This quotation has expired. Generate a new version.');
            }

            // If the price was overridden, spread the difference across lines proportionally
            $factor = (float) $quotation->calculated_total > 0
                ? (float) $quotation->final_total / (float) $quotation->calculated_total
                : 1.0;

            foreach ($quotation->breakdown['lines'] ?? [] as $line) {
                $lineTotal = round($line['total'] * $factor, 2);
                $qty = max(1, (int) $line['quantity']);

                $order->items()->whereKey($line['item_id'])->update([
                    'unit_price' => round($lineTotal / $qty, 2),
                    'total_price' => $lineTotal,
                ]);
            }

            $quotation->update([
                'status' => 'accepted',
                'accepted_by' => auth()->id(),
                'accepted_at' => now(),
            ]);

            $order->update([
                'status' => 'confirmed',
                'total_amount' => $quotation->final_total,
            ]);
                 Audit::log('quotation.accepted', $quotation, "Quotation v{$quotation->version} accepted for {$order->order_number}", [
                'final_total' => (float) $quotation->final_total,
            ]);

            return $quotation;
        });
    }
}