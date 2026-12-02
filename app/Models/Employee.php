<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'unit_id', 'user_id', 'employee_code', 'name', 'designation', 'phone',
        'joining_date', 'basic_salary', 'allowance', 'overtime_rate', 'paid_leave_quota', 'status',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
            'basic_salary' => 'decimal:2',
            'allowance' => 'decimal:2',
            'overtime_rate' => 'decimal:2',
            'paid_leave_quota' => 'integer',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Role-scoped records: a unit manager sees only the staff of their own unit.
     * Press responsible and accountant see the whole press.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->role === User::ROLE_UNIT_MANAGER) {
            return $user->unit_id
                ? $query->where('unit_id', $user->unit_id)
                : $query->whereRaw('1 = 0');
        }

        return $query;
    }

    /** Paid leave days already approved or waiting for approval in a year */
       /**
     * Paid leave days used or reserved in a year:
     * pending requests count the requested days, decided requests count only the approved days.
     */
    public function paidLeaveCommitted(int $year, ?int $exceptRequestId = null): int
    {
        $requests = $this->leaves()
            ->where('type', 'paid')
            ->whereIn('status', ['pending', 'approved', 'partially_approved'])
            ->whereYear('start_date', $year)
            ->when($exceptRequestId, fn ($q) => $q->where('id', '!=', $exceptRequestId))
            ->get(['status', 'days', 'approved_days']);

        return (int) $requests->sum(
            fn ($r) => $r->status === 'pending' ? $r->days : $r->approved_days
        );
    }
    public function paidLeaveRemaining(int $year): int
    {
        return max(0, (int) $this->paid_leave_quota - $this->paidLeaveCommitted($year));
    }
}