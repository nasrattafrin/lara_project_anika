<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Models\Tenant;
use App\Models\Unit;
use DomainException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    /** Create a draft payroll for a month, with one line per active employee */
    public function generate(string $period, int $workingDays, ?string $notes): PayrollRun
    {
        return DB::transaction(function () use ($period, $workingDays, $notes) {
            $tenantId = auth()->user()->tenant_id;

            // Serialize payroll runs of the same press
            Tenant::whereKey($tenantId)->lockForUpdate()->first();

            if (PayrollRun::where('period', $period)->exists()) {
                throw new DomainException("A payroll run for {$period} already exists.");
            }

            $employees = $this->payableEmployees($period);

            if ($employees->isEmpty()) {
                throw new DomainException('There are no active employees to pay for this period.');
            }

            $run = PayrollRun::create([
                'tenant_id' => $tenantId,
                'period' => $period,
                'working_days' => $workingDays,
                'status' => 'draft',
                'total_gross' => 0,
                'total_deductions' => 0,
                'total_net' => 0,
                'notes' => $notes,
                'created_by' => auth()->id(),
            ]);

            foreach ($employees as $employee) {
                $this->buildItem($run, $employee, null);
            }

            $this->updateTotals($run);

            return $run;
        });
    }

    /** Re-read attendance. Bonus and other deductions you typed are kept. */
    public function refresh(PayrollRun $run): void
    {
        DB::transaction(function () use ($run) {
            $run = $this->lockDraft($run);
            $existing = $run->items()->get()->keyBy('employee_id');

            foreach ($this->payableEmployees($run->period) as $employee) {
                $this->buildItem($run, $employee, $existing->get($employee->id));
            }

            $this->updateTotals($run);
        });
    }

    public function updateItem(PayrollItem $item, float $bonus, float $other, ?string $note): void
    {
        DB::transaction(function () use ($item, $bonus, $other, $note) {
            $run = PayrollRun::whereKey($item->payroll_run_id)->lockForUpdate()->firstOrFail();

            if (!$run->isDraft()) {
                throw new DomainException('Only a draft payroll can be edited.');
            }

            $item = PayrollItem::whereKey($item->id)->firstOrFail();

            $totals = $this->totalsFor(
                (float) $item->basic, (float) $item->allowance, (float) $item->overtime_pay,
                round($bonus, 2), (float) $item->absence_deduction, round($other, 2)
            );

            $item->update([
                'bonus' => round($bonus, 2),
                'other_deduction' => round($other, 2),
                'other_deduction_note' => $note,
            ] + $totals);

            $this->updateTotals($run);
        });
    }

    /** A different person must approve than the one who prepared it */
    public function approve(PayrollRun $run): void
    {
        DB::transaction(function () use ($run) {
            $run = $this->lockDraft($run);

            if ($run->items()->count() === 0) {
                throw new DomainException('This payroll has no lines.');
            }

            if ((int) $run->created_by === (int) auth()->id()) {
                throw new DomainException('A different person must approve a payroll you prepared.');
            }

            $run->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
                        Audit::log('payroll.approved', $run, "Payroll {$run->period} approved", ['total_net' => (float) $run->total_net]);
        });
    }

    /** Mark as paid and post one expense per unit (unit accounting) */
    public function markPaid(PayrollRun $run, string $paidAt): void
    {
        DB::transaction(function () use ($run, $paidAt) {
            $run = PayrollRun::whereKey($run->id)->lockForUpdate()->firstOrFail();

            if ($run->status !== 'approved') {
                throw new DomainException('Only an approved payroll can be marked as paid.');
            }

            $run->update([
                'status' => 'paid',
                'paid_by' => auth()->id(),
                'paid_at' => $paidAt,
            ]);

            $groups = $run->items()->get()->groupBy(fn ($i) => $i->unit_id ?? 0);

            foreach ($groups as $unitId => $items) {
                $amount = round($items->sum('net'), 2);

                if ($amount <= 0) {
                    continue;
                }

                $unitName = $unitId
                    ? (Unit::withTrashed()->whereKey($unitId)->value('name') ?? 'Unit ' . $unitId)
                    : 'No unit';

                Expense::create([
                    'tenant_id' => $run->tenant_id,
                    'unit_id' => $unitId ?: null,
                    'category' => 'payroll',
                    'amount' => $amount,
                    'expense_date' => $paidAt,
                    'description' => "Payroll {$run->period}: {$items->count()} employee(s) ({$unitName})",
                    'reference' => 'PAYROLL-' . $run->period,
                    'payroll_run_id' => $run->id,
                    'created_by' => auth()->id(),
                ]);
            }
        });
                    Audit::log('payroll.paid', $run, "Payroll {$run->period} marked as paid on {$paidAt}", ['total_net' => (float) $run->total_net]);
    }

    public function deleteDraft(PayrollRun $run): void
    {
        DB::transaction(function () use ($run) {
            $this->lockDraft($run)->delete();
        });
    }

    // ------------------------------------------------------------------

    private function lockDraft(PayrollRun $run): PayrollRun
    {
        $run = PayrollRun::whereKey($run->id)->lockForUpdate()->firstOrFail();

        if (!$run->isDraft()) {
            throw new DomainException('Only a draft payroll can be changed.');
        }

        return $run;
    }

    private function periodRange(string $period): array
    {
        $start = Carbon::createFromFormat('Y-m-d', $period . '-01')->startOfDay();

        return [$start, $start->copy()->endOfMonth()];
    }

    private function payableEmployees(string $period)
    {
        [, $end] = $this->periodRange($period);

        return Employee::where('status', 'active')
            ->whereDate('joining_date', '<=', $end->toDateString())
            ->orderBy('name')
            ->get();
    }

    private function buildItem(PayrollRun $run, Employee $employee, ?PayrollItem $existing): PayrollItem
    {
        [$start, $end] = $this->periodRange($run->period);

        $rows = AttendanceRecord::where('employee_id', $employee->id)
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $absent = $rows->where('status', 'absent')->count() + 0.5 * $rows->where('status', 'half_day')->count();
        $unpaid = $rows->where('status', 'unpaid_leave')->count();
        $otHours = (float) $rows->whereIn('status', ['present', 'half_day'])->sum('overtime_hours');

        $basic = round((float) $employee->basic_salary, 2);
        $allowance = round((float) $employee->allowance, 2);

        $perDay = $run->working_days > 0 ? ($basic + $allowance) / $run->working_days : 0;
        $absenceDeduction = min($basic + $allowance, round($perDay * ($absent + $unpaid), 2));
        $otPay = round($otHours * (float) $employee->overtime_rate, 2);

        $bonus = $existing ? (float) $existing->bonus : 0.0;
        $other = $existing ? (float) $existing->other_deduction : 0.0;

        $data = [
            'tenant_id' => $run->tenant_id,
            'payroll_run_id' => $run->id,
            'employee_id' => $employee->id,
            'unit_id' => $employee->unit_id,
            'employee_code' => $employee->employee_code,
            'employee_name' => $employee->name,
            'designation' => $employee->designation,
            'basic' => $basic,
            'allowance' => $allowance,
            'overtime_hours' => $otHours,
            'overtime_pay' => $otPay,
            'bonus' => $bonus,
            'absent_days' => $absent,
            'unpaid_leave_days' => $unpaid,
            'absence_deduction' => $absenceDeduction,
            'other_deduction' => $other,
        ] + $this->totalsFor($basic, $allowance, $otPay, $bonus, $absenceDeduction, $other);

        if ($existing) {
            $existing->update($data);

            return $existing;
        }

        return PayrollItem::create($data);
    }

    private function totalsFor(float $basic, float $allowance, float $otPay, float $bonus, float $absenceDeduction, float $other): array
    {
        $gross = round($basic + $allowance + $otPay + $bonus, 2);
        $deductions = round($absenceDeduction + $other, 2);

        return [
            'gross' => $gross,
            'total_deductions' => $deductions,
            'net' => max(0.0, round($gross - $deductions, 2)),
        ];
    }

    private function updateTotals(PayrollRun $run): void
    {
        $items = $run->items()->get();

        $run->update([
            'total_gross' => round($items->sum('gross'), 2),
            'total_deductions' => round($items->sum('total_deductions'), 2),
            'total_net' => round($items->sum('net'), 2),
        ]);
    }
}