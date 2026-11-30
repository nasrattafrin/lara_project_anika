<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderInvoice extends Model
{
    use BelongsToTenant;

    public const OPEN_STATUSES = ['issued', 'partially_paid'];

    protected $fillable = [
        'tenant_id', 'order_id', 'customer_id', 'invoice_number', 'issue_date', 'due_date',
        'subtotal', 'tax_amount', 'discount', 'total', 'paid_amount', 'cost_amount',
        'status', 'lines', 'notes', 'void_reason', 'voided_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'voided_at' => 'datetime',
            'lines' => 'array',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'cost_amount' => 'decimal:2',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(OrderPayment::class, 'order_invoice_id')
            ->orderByDesc('paid_at')->orderByDesc('id');
    }

    public function balance(): float
    {
        return round((float) $this->total - (float) $this->paid_amount, 2);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN_STATUSES, true);
    }

    public function daysOverdue(): int
    {
        if (!$this->isOpen() || !$this->due_date) {
            return 0;
        }

        $days = (int) round((today()->getTimestamp() - $this->due_date->getTimestamp()) / 86400);

        return max(0, $days);
    }

    public function isOverdue(): bool
    {
        return $this->daysOverdue() > 0;
    }

    public function agingBand(): string
    {
        $d = $this->daysOverdue();

        return match (true) {
            $d === 0 => 'Not yet due',
            $d <= 30 => '1-30 days',
            $d <= 60 => '31-60 days',
            $d <= 90 => '61-90 days',
            default => '90+ days',
        };
    }
}