<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPayment extends Model
{
    use BelongsToTenant;

    public const METHODS = [
        'cash' => 'Cash',
        'bank' => 'Bank transfer',
        'bkash' => 'bKash',
        'card' => 'Card',
        'cheque' => 'Cheque',
    ];

    protected $fillable = [
        'tenant_id', 'order_invoice_id', 'amount', 'method', 'reference',
        'idempotency_key', 'paid_at', 'notes', 'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'date',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(OrderInvoice::class, 'order_invoice_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function methodLabel(): string
    {
        return self::METHODS[$this->method] ?? $this->method;
    }
}