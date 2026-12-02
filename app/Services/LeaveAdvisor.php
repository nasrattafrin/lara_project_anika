<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\ProductionJob;
use Illuminate\Support\Carbon;

class LeaveAdvisor
{
    /** Share of the unit team that must be present for a day to look safe or acceptable */
    private const SAFE_FROM = 75;
    private const CAUTION_FROM = 50;

    /**
     * Look at every requested day and decide how safe it is to approve.
     *
     * Rules for one day:
     * - coverage = staff present (without this employee and teammates already on leave) / team size
     * - coverage 75% or more: safe, 50% or more: caution, less: risky
     * - a unit with a single employee is at least "caution"
     * - a job due in the unit on that day raises the level by one step
     * - paid leave is limited to the balance: the safest days are suggested first
     */
    public function analyze(LeaveRequest $request): array
    {
        $request->loadMissing('employee');
        $employee = $request->employee;

        $dates = $request->requestedDates();
        $first = $dates[0];
        $last = end($dates);

        $teamIds = Employee::where('status', 'active')
            ->where('unit_id', $employee->unit_id)
            ->where('id', '!=', $employee->id)
            ->pluck('id')
            ->all();

        $teamSize = count($teamIds) + 1;

        // Teammates already on approved leave, per day
        $onLeave = AttendanceRecord::whereIn('employee_id', $teamIds)
            ->whereIn('status', ['paid_leave', 'unpaid_leave'])
            ->whereBetween('work_date', [$first, $last])
            ->get()
            ->groupBy(fn ($r) => $r->work_date->toDateString())
            ->map(fn ($group) => $group->count());

        // Teammates with a request still waiting for a decision
        $pendingOthers = LeaveRequest::whereIn('employee_id', $teamIds)
            ->where('status', 'pending')
            ->where('start_date', '<=', $last)
            ->where('end_date', '>=', $first)
            ->get();

        // Jobs of the unit that are due on these days
        $jobsDue = $employee->unit_id
            ? ProductionJob::where('unit_id', $employee->unit_id)
                ->whereIn('status', ['queued', 'printing', 'qc'])
                ->whereBetween('deadline', [$first, $last])
                ->get()
                ->groupBy(fn ($j) => $j->deadline->toDateString())
                ->map(fn ($group) => $group->count())
            : collect();

        // What the employee already has on the attendance sheet
        $own = AttendanceRecord::where('employee_id', $employee->id)
            ->whereBetween('work_date', [$first, $last])
            ->get()
            ->keyBy(fn ($r) => $r->work_date->toDateString());

        $rows = [];

        foreach ($dates as $date) {
            $leaveCount = (int) ($onLeave[$date] ?? 0);
            $dueCount = (int) ($jobsDue[$date] ?? 0);

            $pendingCount = $pendingOthers->filter(
                fn ($p) => $p->start_date->toDateString() <= $date && $p->end_date->toDateString() >= $date
            )->count();

            $available = max(0, $teamSize - 1 - $leaveCount);
            $coverage = (int) round(($available / $teamSize) * 100);

            if ($teamSize === 1) {
                $level = 'warn';
            } elseif ($coverage >= self::SAFE_FROM) {
                $level = 'ok';
            } elseif ($coverage >= self::CAUTION_FROM) {
                $level = 'warn';
            } else {
                $level = 'danger';
            }

            if ($dueCount > 0) {
                $level = $level === 'ok' ? 'warn' : 'danger';
            }

            $notes = ["{$available} of {$teamSize} staff would be present"];

            if ($teamSize === 1) {
                $notes[] = 'Only staff member of the unit';
            }
            if ($leaveCount > 0) {
                $notes[] = "{$leaveCount} teammate(s) already on approved leave";
            }
            if ($pendingCount > 0) {
                $notes[] = "{$pendingCount} other pending request(s) for this day";
            }
            if ($dueCount > 0) {
                $notes[] = "{$dueCount} job(s) due this day";
            }
            if (isset($own[$date])) {
                $notes[] = 'Already marked ' . strtolower(AttendanceRecord::STATUSES[$own[$date]->status] ?? $own[$date]->status) . ' on the attendance sheet';
            }

            $rows[] = [
                'date' => $date,
                'label' => Carbon::parse($date)->format('D d M'),
                'level' => $level,
                'available' => $available,
                'team_size' => $teamSize,
                'coverage' => $coverage,
                'on_leave' => $leaveCount,
                'pending_others' => $pendingCount,
                'jobs_due' => $dueCount,
                'notes' => $notes,
                'suggested' => false,
                'over_quota' => false,
            ];
        }

        // Paid leave cannot pass the balance. Unpaid leave has no limit.
        $quotaRemaining = $request->type === 'paid'
            ? max(0, (int) $employee->paid_leave_quota - $employee->paidLeaveCommitted($request->start_date->year, $request->id))
            : null;

        $limit = $quotaRemaining ?? count($rows);

        // Safe days first, then caution days, earlier dates first. Risky days are never suggested.
        $candidates = [];

        foreach ($rows as $i => $row) {
            if ($row['level'] !== 'danger') {
                $candidates[] = $i;
            }
        }

        usort($candidates, function ($a, $b) use ($rows) {
            return [$rows[$a]['level'] === 'ok' ? 0 : 1, $rows[$a]['date']]
                <=> [$rows[$b]['level'] === 'ok' ? 0 : 1, $rows[$b]['date']];
        });

        foreach ($candidates as $position => $i) {
            if ($position < $limit) {
                $rows[$i]['suggested'] = true;
            } else {
                $rows[$i]['over_quota'] = true;
                $rows[$i]['notes'][] = 'Over the paid leave balance';
            }
        }

        $suggested = array_values(array_map(
            fn ($r) => $r['date'],
            array_filter($rows, fn ($r) => $r['suggested'])
        ));

        $total = count($rows);
        $count = count($suggested);

        if ($count === $total) {
            $recommendation = 'all';
            $summary = "All {$total} day(s) look safe to approve.";
        } elseif ($count === 0) {
            $recommendation = 'none';
            $summary = 'No day looks safe to approve. Check the reasons below, or reject the request.';
        } else {
            $recommendation = 'partial';
            $labels = implode(', ', array_map(
                fn ($r) => $r['label'],
                array_filter($rows, fn ($r) => $r['suggested'])
            ));
            $summary = "Suggested: approve {$count} of {$total} day(s) ({$labels}). "
                . 'The other day(s) are risky or over the leave balance.';
        }

        return [
            'rows' => $rows,
            'suggested' => $suggested,
            'recommendation' => $recommendation,
            'summary' => $summary,
            'team_size' => $teamSize,
            'quota_remaining' => $quotaRemaining,
        ];
    }
}