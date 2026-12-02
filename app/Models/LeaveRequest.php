<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use BelongsToTenant;

    public const STATUS_LABELS = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'partially_approved' => 'Partially approved',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'tenant_id', 'employee_id', 'type', 'start_date', 'end_date', 'days',
        'approved_days', 'approved_dates', 'rest_as_unpaid', 'reason',
        'status', 'requested_by', 'decided_by', 'decided_at', 'decision_note',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'decided_at' => 'datetime',
            'approved_dates' => 'array',
            'rest_as_unpaid' => 'boolean',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    /** Every calendar day of the request as Y-m-d */
    public function requestedDates(): array
    {
        $dates = [];
        $day = $this->start_date->copy();

        while ($day->lte($this->end_date)) {
            $dates[] = $day->toDateString();
            $day->addDay();
        }

        return $dates;
    }

    /** Approved days. Requests approved before partial approval existed count as fully approved. */
    public function approvedDateList(): array
    {
        if ($this->approved_dates !== null) {
            return $this->approved_dates;
        }

        return $this->status === 'approved' ? $this->requestedDates() : [];
    }

    /** Requested days that were not approved */
    public function declinedDateList(): array
    {
        if (!in_array($this->status, ['approved', 'partially_approved'], true)) {
            return [];
        }

        return array_values(array_diff($this->requestedDates(), $this->approvedDateList()));
    }
}