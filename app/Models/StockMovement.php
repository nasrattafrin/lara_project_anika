<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use BelongsToTenant;

    public const TYPES = [
        'receipt' => 'Receipt (stock in)',
        'issue' => 'Issue (to production)',
        'scrap' => 'Scrap / wastage',
        'adjustment' => 'Adjustment (+/-)',
    ];

    protected $fillable = [
        'tenant_id', 'inventory_item_id', 'type', 'qty_delta', 'balance_after',
        'unit_id', 'production_job_id', 'reference', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'qty_delta' => 'decimal:3',
            'balance_after' => 'decimal:3',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class)->withTrashed();
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(ProductionJob::class, 'production_job_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}