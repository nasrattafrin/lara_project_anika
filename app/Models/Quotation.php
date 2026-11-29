<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quotation extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'order_id', 'version', 'status',
        'subtotal', 'profit_amount', 'tax_amount', 'calculated_total', 'final_total',
        'override_reason', 'breakdown', 'valid_until', 'notes',
        'created_by', 'accepted_by', 'accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'breakdown' => 'array',
            'valid_until' => 'date',
            'accepted_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'profit_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'calculated_total' => 'decimal:2',
            'final_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function acceptor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }

    public function isExpired(): bool
    {
        return $this->valid_until !== null
            && $this->valid_until->copy()->endOfDay()->isPast();
    }
}