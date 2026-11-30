<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use DomainException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LeaveService
{
    private const MAX_DAYS = 60;

    public function request(Employee $employee, string $type, string $start, string $end, string $reason): LeaveRequest
    {
        return DB::transaction(function () use ($employee, $type, $start, $end, $reason) {
            $employee = Employee::whereKey($employee->id)->lockForUpdate()->firstOrFail();

            if ($employee->status !== 'active') {
                throw new DomainException('This employee is not active.');
            }

            $from = Carbon::parse($start)->startOfDay();
            $to = Carbon::parse($end)->startOfDay();

            if ($to->lt($from)) {
                throw new DomainException('The end date cannot be before the start date.');
            }

            $days = (int) $from->diffInDays($to) + 1;

            if ($days > self::MAX_DAYS) {
                throw new DomainException('A leave request cannot be longer than ' . self::MAX_DAYS . ' days.');
            }

            $overlap = LeaveRequest::where('employee_id', $employee->id)
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_date', '<=', $to->toDateString())
                ->where('end_date', '>=', $from->toDateString())
                ->exists();

            if ($overlap) {
                throw new DomainException('This employee already has a leave request in these dates.');
            }

            if ($type === 'paid' && $days > $employee->paidLeaveRemaining($from->year)) {
                throw new DomainException(
                    'Not enough paid leave. Remaining this year: ' . $employee->paidLeaveRemaining($from->year) . ' day(s).'
                );
            }

            return LeaveRequest::create([
                'tenant_id' => $employee->tenant_id,
                'employee_id' => $employee->id,
                'type' => $type,
                'start_date' => $from->toDateString(),
                'end_date' => $to->toDateString(),
                'days' => $days,
                'reason' => $reason,
                'status' => 'pending',
                'requested_by' => auth()->id(),
            ]);
        });
    }

    /** Approving writes the leave days into the attendance sheet */
    public function approve(LeaveRequest $request, ?string $note): void
    {
        DB::transaction(function () use ($request, $note) {
            $request = LeaveRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if ($request->status !== 'pending') {
                throw new DomainException('Only pending requests can be approved.');
            }

            $employee = Employee::whereKey($request->employee_id)->lockForUpdate()->firstOrFail();

            if ($request->type === 'paid') {
                $committed = $employee->paidLeaveCommitted($request->start_date->year, $request->id);

                if ($committed + $request->days > (int) $employee->paid_leave_quota) {
                    throw new DomainException('This request is more than the paid leave balance of the employee.');
                }
            }

            $request->update([
                'status' => 'approved',
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'decision_note' => $note,
            ]);

            $status = $request->type === 'paid' ? 'paid_leave' : 'unpaid_leave';
            $date = $request->start_date->copy();

            for ($i = 0; $i < $request->days; $i++) {
                AttendanceRecord::updateOrCreate(
                    ['employee_id' => $employee->id, 'work_date' => $date->toDateString()],
                    [
                        'tenant_id' => $employee->tenant_id,
                        'status' => $status,
                        'overtime_hours' => 0,
                        'notes' => 'Leave request #' . $request->id,
                        'recorded_by' => auth()->id(),
                    ]
                );
                $date->addDay();
            }
        });
    }

    public function reject(LeaveRequest $request, string $note): void
    {
        DB::transaction(function () use ($request, $note) {
            $request = LeaveRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if ($request->status !== 'pending') {
                throw new DomainException('Only pending requests can be rejected.');
            }

            $request->update([
                'status' => 'rejected',
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'decision_note' => $note,
            ]);
        });
    }
}