<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    use BelongsToTenant;

    public const CATEGORIES = [
        'paper' => 'Paper',
        'ink' => 'Ink',
        'plate' => 'Plate',
        'chemical' => 'Chemical',
        'other' => 'Other',
    ];

    protected $fillable = [
        'tenant_id', 'sku', 'name', 'category', 'measure_unit',
        'quantity', 'reorder_level', 'cost_per_unit', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'reorder_level' => 'decimal:3',
            'cost_per_unit' => 'decimal:4',
            'is_active' => 'boolean',
        ];
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->orderByDesc('id');
    }

    /** At or below the reorder level (only when a level is set) */
    public function isLow(): bool
    {
        return (float) $this->reorder_level > 0
            && (float) $this->quantity <= (float) $this->reorder_level;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}