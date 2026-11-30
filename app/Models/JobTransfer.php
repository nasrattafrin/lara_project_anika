<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobTransfer extends Model
{
    use BelongsToTenant;

    /** A job can have only one transfer in these states */
    public const OPEN = ['requested', 'approved', 'handed_over'];

    protected $fillable = [
        'tenant_id', 'production_job_id', 'from_unit_id', 'to_unit_id', 'status',
        'reason', 'remaining_quantity', 'requested_by',
        'decided_by', 'decided_at', 'decision_note',
        'handover_by', 'handover_quantity', 'handover_note', 'handed_over_at',
        'received_by', 'received_quantity', 'receive_note', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'decided_at' => 'datetime',
            'handed_over_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(ProductionJob::class, 'production_job_id');
    }

    public function fromUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'from_unit_id')->withTrashed();
    }

    public function toUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'to_unit_id')->withTrashed();
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function handoverUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handover_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN, true);
    }
}