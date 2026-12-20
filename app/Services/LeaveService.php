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
                ->whereIn('status', ['pending', 'approved', 'partially_approved'])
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
                'approved_days' => 0,
                'reason' => $reason,
                'status' => 'pending',
                'requested_by' => auth()->id(),
            ]);
        });
    }

    /**
     * Approve some or all of the requested days.
     *
     * - Only the chosen days become leave and use the paid leave balance.
     * - Approving fewer days than requested needs a note.
     * - The days that were not approved are normal working days, unless
     *   $restAsUnpaid is set: then they are saved as unpaid leave (salary is deducted).
     *
     * @param array<int, string> $dates Y-m-d dates chosen by the approver
     */
    public function approve(LeaveRequest $request, array $dates, ?string $note, bool $restAsUnpaid = false): void
    {
        DB::transaction(function () use ($request, $dates, $note, $restAsUnpaid) {
            $request = LeaveRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (!$request->isPending()) {
                throw new DomainException('Only pending requests can be approved.');
            }

            $employee = Employee::whereKey($request->employee_id)->lockForUpdate()->firstOrFail();

            $requested = $request->requestedDates();
            $chosen = array_values(array_unique($dates));

            if (count($chosen) === 0) {
                throw new DomainException('Select at least one day to approve, or reject the request.');
            }

            if (!empty(array_diff($chosen, $requested))) {
                throw new DomainException('One or more selected days are outside the requested dates.');
            }

            sort($chosen);

            $partial = count($chosen) < count($requested);

            if ($partial && trim((string) $note) === '') {
                throw new DomainException('A note is required when you approve fewer days than requested.');
            }

            if ($request->type === 'paid') {
                $committed = $employee->paidLeaveCommitted($request->start_date->year, $request->id);

                if ($committed + count($chosen) > (int) $employee->paid_leave_quota) {
                    throw new DomainException('The selected days are more than the paid leave balance of the employee.');
                }
            }

            $request->update([
                'status' => $partial ? 'partially_approved' : 'approved',
                'approved_days' => count($chosen),
                'approved_dates' => $chosen,
                'rest_as_unpaid' => $partial && $restAsUnpaid,
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'decision_note' => $note,
            ]);

            $leaveStatus = $request->type === 'paid' ? 'paid_leave' : 'unpaid_leave';

            foreach ($chosen as $date) {
                $this->markAttendance($employee, $date, $leaveStatus, $request, 'Leave request #' . $request->id);
            }

            $declined = array_values(array_diff($requested, $chosen));

            if ($partial && $restAsUnpaid) {
                foreach ($declined as $date) {
                    $this->markAttendance(
                        $employee, $date, 'unpaid_leave', $request,
                        'Leave request #' . $request->id . ': not approved, counted as unpaid leave'
                    );
                }
            }

            Audit::log(
                $partial ? 'leave.partially_approved' : 'leave.approved',
                $request,
                "Leave #{$request->id}: requested " . count($requested) . ' day(s), approved ' . count($chosen),
                [
                    'employee_id' => $employee->id,
                    'type' => $request->type,
                    'approved_dates' => $chosen,
                    'declined_dates' => $declined,
                    'rest_as_unpaid' => $partial && $restAsUnpaid,
                    'note' => $note,
                ]
            );
        });
    }

    public function reject(LeaveRequest $request, string $note): void
    {
        DB::transaction(function () use ($request, $note) {
            $request = LeaveRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (!$request->isPending()) {
                throw new DomainException('Only pending requests can be rejected.');
            }

            $request->update([
                'status' => 'rejected',
                'approved_days' => 0,
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'decision_note' => $note,
            ]);

            Audit::log('leave.rejected', $request, "Leave #{$request->id} rejected: {$note}", [
                'employee_id' => $request->employee_id,
            ]);
        });
    }

    private function markAttendance(Employee $employee, string $date, string $status, LeaveRequest $request, string $note): void
    {
        AttendanceRecord::updateOrCreate(
            ['employee_id' => $employee->id, 'work_date' => $date],
            [
                'tenant_id' => $employee->tenant_id,
                'status' => $status,
                'overtime_hours' => 0,
                'notes' => $note,
                'recorded_by' => auth()->id(),
            ]
        );
    }
}