<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use SoftDeletes, BelongsToTenant;

    /** Statuses in lifecycle order (cancelled is separate) */
    public const FLOW = [
        'draft', 'quoted', 'confirmed', 'allocated',
        'in_production', 'qc', 'ready', 'delivered',
    ];

    /** Statuses where the order can still be cancelled */
    public const CANCELLABLE = ['draft', 'quoted', 'confirmed'];

    protected $fillable = [
        'tenant_id', 'customer_id', 'order_number', 'status',
        'total_amount', 'deadline', 'notes', 'cancelled_at', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'total_amount' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(ProductionJob::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class)->orderByDesc('version');
    }
        public function files(): HasMany
    {
        return $this->hasMany(OrderFile::class)->orderByDesc('version');
    }
        public function invoice(): HasOne
    {
        return $this->hasOne(OrderInvoice::class)->where('status', '!=', 'cancelled');
    }

    public function canCancel(): bool
    {
        return in_array($this->status, self::CANCELLABLE, true);
    }
        private const TRACKING_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /** Every new order gets an unguessable tracking code */
    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->tracking_code)) {
                $order->tracking_code = self::newTrackingCode();
            }
        });
    }

    /** 10 random characters, no 0/O/1/I. About 800 trillion combinations. */
    public static function newTrackingCode(): string
    {
        do {
            $code = '';

            for ($i = 0; $i < 10; $i++) {
                $code .= self::TRACKING_ALPHABET[random_int(0, strlen(self::TRACKING_ALPHABET) - 1)];
            }
        } while (self::withoutGlobalScopes()->withTrashed()->where('tracking_code', $code)->exists());

        return $code;
    }

    /** K7M2Q-9XP4H */
    public function trackingCodeFormatted(): string
    {
        return $this->tracking_code
            ? substr($this->tracking_code, 0, 5) . '-' . substr($this->tracking_code, 5)
            : '';
    }

    public function trackingUrl(): string
    {
        return route('track.show', $this->tracking_code);
    }

       /**
     * Order numbers run separately for every press: ORD-2026-0001.
     * Call this inside a DB transaction, the tenant row lock then
     * stops two orders from getting the same number.
     */
    public static function generateOrderNumber(?int $tenantId = null): string
    {
        $tenantId = $tenantId ?? auth()->user()?->tenant_id;

        Tenant::whereKey($tenantId)->lockForUpdate()->first();

        $year = now()->year;

        $count = self::withoutGlobalScopes()->withTrashed()
            ->where('tenant_id', $tenantId)
            ->whereYear('created_at', $year)
            ->count() + 1;

        return 'ORD-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}