<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'process_type', 'material_cost', 'printing_cost',
        'finishing_cost', 'profit_percent', 'tax_percent', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'material_cost' => 'decimal:4',
            'printing_cost' => 'decimal:4',
            'finishing_cost' => 'decimal:4',
            'profit_percent' => 'decimal:2',
            'tax_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function typeLabel(): string
    {
        return Machine::TYPES[$this->process_type] ?? $this->process_type;
    }

    /** Cost of one piece before profit and tax */
    public function baseCostPerPiece(): float
    {
        return (float) $this->material_cost + (float) $this->printing_cost + (float) $this->finishing_cost;
    }
}