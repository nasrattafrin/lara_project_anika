<?php

namespace App\Services;

use App\Models\InventoryItem;
use App\Models\StockMovement;
use DomainException;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Post one stock movement. The item row is locked so two requests
     * can never drive the stock below zero.
     */
    public function post(
        InventoryItem $item,
        string $type,
        float $quantity,
        ?int $unitId,
        ?int $jobId,
        string $reference,
        ?string $notes
    ): StockMovement {
        return DB::transaction(function () use ($item, $type, $quantity, $unitId, $jobId, $reference, $notes) {
            $item = InventoryItem::whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (!$item->is_active) {
                throw new DomainException('This item is inactive.');
            }

            $quantity = round($quantity, 3);

            $delta = match ($type) {
                'receipt' => abs($quantity),
                'issue', 'scrap' => -abs($quantity),
                'adjustment' => $quantity,
                default => throw new DomainException('Unknown movement type.'),
            };

            if ($delta == 0.0) {
                throw new DomainException('The quantity cannot be zero.');
            }

            $balance = round((float) $item->quantity + $delta, 3);

            if ($balance < 0) {
                throw new DomainException(
                    'Not enough stock. Available: ' . rtrim(rtrim(number_format((float) $item->quantity, 3), '0'), '.')
                    . ' ' . $item->measure_unit . '.'
                );
            }

            $item->update(['quantity' => $balance]);

            return StockMovement::create([
                'tenant_id' => $item->tenant_id,
                'inventory_item_id' => $item->id,
                'type' => $type,
                'qty_delta' => $delta,
                'balance_after' => $balance,
                'unit_id' => $unitId,
                'production_job_id' => $jobId,
                'reference' => $reference,
                'notes' => $notes,
                'created_by' => auth()->id(),
            ]);
                        Audit::log('stock.' . $type, $item, "{$type}: {$delta} {$item->measure_unit} of {$item->sku}", [
                'balance_after' => $balance,
                'reference' => $reference,
            ]);

            return $movement;
        });
    }
}