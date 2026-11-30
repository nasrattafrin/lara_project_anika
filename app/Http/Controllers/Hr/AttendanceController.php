<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    private function employeesQuery(Request $request)
    {
        return Employee::visibleTo(auth()->user())
            ->where('status', 'active')
            ->when(
                auth()->user()->role === User::ROLE_PRESS_RESPONSIBLE && $request->filled('unit_id'),
                fn ($q) => $q->where('unit_id', $request->unit_id)
            )
            ->orderBy('name');
    }

    /** Daily attendance sheet */
    public function index(Request $request)
    {
        $date = $this->parseDate($request->input('date'), today());

        $employees = $this->employeesQuery($request)->with('unit')->get();

        $records = AttendanceRecord::whereDate('work_date', $date->toDateString())
            ->whereIn('employee_id', $employees->pluck('id'))
            ->get()->keyBy('employee_id');

        $units = Unit::where('status', 'active')->orderBy('name')->get();

        return view('hr.attendance.index', compact('employees', 'records', 'date', 'units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'rows' => 'required|array',
        ]);

        $allowed = Employee::visibleTo(auth()->user())->where('status', 'active')->pluck('id')->all();
        $saved = 0;

        foreach ($data['rows'] as $employeeId => $row) {
            if (!in_array((int) $employeeId, $allowed, true)) {
                continue;
            }

            $status = $row['status'] ?? null;

            if (!in_array($status, ['present', 'absent', 'half_day'], true)) {
                continue;
            }

            // Approved leave days are controlled by the leave request
            $existing = AttendanceRecord::where('employee_id', $employeeId)
                ->whereDate('work_date', $data['date'])->first();

            if ($existing && in_array($existing->status, ['paid_leave', 'unpaid_leave'], true)) {
                continue;
            }

            $overtime = max(0, min(16, (float) ($row['overtime'] ?? 0)));

            if ($status === 'absent') {
                $overtime = 0;
            }

            AttendanceRecord::updateOrCreate(
                ['employee_id' => $employeeId, 'work_date' => $data['date']],
                [
                    'tenant_id' => auth()->user()->tenant_id,
                    'status' => $status,
                    'overtime_hours' => $overtime,
                    'recorded_by' => auth()->id(),
                ]
            );

            $saved++;
        }

        return redirect()->route('hr.attendance.index', [
            'date' => $data['date'],
            'unit_id' => $request->input('unit_id'),
        ])->with('success', "Attendance saved for {$saved} employee(s).");
    }

    /** Monthly summary per employee */
    public function summary(Request $request)
    {
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->input('month'))
            ? $request->input('month')
            : today()->format('Y-m');

        $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
        $end = $start->copy()->endOfMonth();

        $employees = $this->employeesQuery($request)->with('unit')->get();

        $records = AttendanceRecord::whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->whereIn('employee_id', $employees->pluck('id'))
            ->get()->groupBy('employee_id');

        $units = Unit::where('status', 'active')->orderBy('name')->get();

        return view('hr.attendance.summary', compact('employees', 'records', 'month', 'start', 'units'));
    }

    private function parseDate(?string $value, Carbon $default): Carbon
    {
        try {
            return $value ? Carbon::parse($value)->startOfDay() : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}