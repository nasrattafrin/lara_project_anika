<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\Audit;

class EmployeeController extends Controller
{
    private function visible()
    {
        return Employee::visibleTo(auth()->user());
    }

    /** Salary is hidden from unit managers */
    private function canSeeSalary(): bool
    {
        return in_array(auth()->user()->role, [User::ROLE_PRESS_RESPONSIBLE, User::ROLE_ACCOUNTANT], true);
    }

    public function index()
    {
        $employees = $this->visible()->with('unit')->orderBy('name')->get();
        $canSeeSalary = $this->canSeeSalary();

        return view('hr.employees.index', compact('employees', 'canSeeSalary'));
    }

    public function create()
    {
        return view('hr.employees.create', [
            'units' => Unit::where('status', 'active')->orderBy('name')->get(),
            'users' => $this->linkableUsers(),
            'nextCode' => 'EMP-' . str_pad(Employee::withoutGlobalScopes()
                ->where('tenant_id', auth()->user()->tenant_id)->count() + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $employee = DB::transaction(function () use ($data) {
            $employee = Employee::create($data + ['tenant_id' => auth()->user()->tenant_id]);
            $this->syncUser($employee);

            return $employee;
        });

        return redirect()->route('hr.employees.show', $employee->id)->with('success', 'Employee added.');
    }

    public function show($id)
    {
        $employee = $this->visible()->with('unit', 'user')->findOrFail($id);

        $start = today()->startOfMonth()->toDateString();
        $end = today()->endOfMonth()->toDateString();

        $records = AttendanceRecord::where('employee_id', $employee->id)
            ->whereBetween('work_date', [$start, $end])->get();

        $stats = [
            'Present' => $records->where('status', 'present')->count(),
            'Absent' => $records->where('status', 'absent')->count(),
            'Half day' => $records->where('status', 'half_day')->count(),
            'Paid leave' => $records->where('status', 'paid_leave')->count(),
            'Unpaid leave' => $records->where('status', 'unpaid_leave')->count(),
            'Overtime hours' => (float) $records->sum('overtime_hours'),
        ];

        $leaves = $employee->leaves()->latest('id')->take(5)->get();
        $canSeeSalary = $this->canSeeSalary();

        return view('hr.employees.show', compact('employee', 'stats', 'leaves', 'canSeeSalary'));
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        return view('hr.employees.edit', [
            'employee' => $employee,
            'units' => Unit::where('status', 'active')->orderBy('name')->get(),
            'users' => $this->linkableUsers($employee),
        ]);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $data = $this->validated($request, $employee);
        $watched = ['basic_salary', 'allowance', 'overtime_rate', 'status', 'unit_id'];
        $before = $employee->only($watched);

        DB::transaction(function () use ($employee, $data, $watched, $before) {
            $employee->update($data);
            $this->syncUser($employee);

            $after = $employee->fresh()->only($watched);

            if ($before != $after) {
                Audit::log('employee.updated', $employee, "Employee {$employee->employee_code} pay or status changed", [
                    'before' => $before,
                    'after' => $after,
                ]);
            }
        });

        return redirect()->route('hr.employees.show', $employee->id)->with('success', 'Employee updated.');
    }

    // ------------------------------------------------------------------

    private function linkableUsers(?Employee $employee = null)
    {
        return User::where('tenant_id', auth()->user()->tenant_id)
            ->whereIn('role', [User::ROLE_UNIT_MANAGER, User::ROLE_OPERATOR, User::ROLE_ACCOUNTANT])
            ->where(function ($q) use ($employee) {
                $q->whereDoesntHave('employee')->orWhere('id', $employee?->user_id);
            })
            ->orderBy('name')
            ->get();
    }

    /** Staff assignment: the login of a manager or operator follows the unit of the employee */
    private function syncUser(Employee $employee): void
    {
        if (!$employee->user_id) {
            return;
        }

        $user = User::find($employee->user_id);

        if ($user && in_array($user->role, [User::ROLE_UNIT_MANAGER, User::ROLE_OPERATOR], true)) {
            $user->update(['unit_id' => $employee->unit_id]);
        }
    }

    private function validated(Request $request, ?Employee $employee = null): array
    {
        $tenantId = auth()->user()->tenant_id;

        return $request->validate([
            'employee_code' => [
                'required', 'string', 'max:30',
                Rule::unique('employees', 'employee_code')->where('tenant_id', $tenantId)->ignore($employee?->id),
            ],
            'name' => 'required|string|max:150',
            'designation' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'unit_id' => [
                'nullable',
                Rule::exists('units', 'id')->where('tenant_id', $tenantId)->whereNull('deleted_at'),
            ],
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('tenant_id', $tenantId)
                    ->whereIn('role', [User::ROLE_UNIT_MANAGER, User::ROLE_OPERATOR, User::ROLE_ACCOUNTANT]),
                Rule::unique('employees', 'user_id')->ignore($employee?->id),
            ],
            'joining_date' => 'required|date|before_or_equal:today',
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'required|numeric|min:0',
            'overtime_rate' => 'required|numeric|min:0',
            'paid_leave_quota' => 'required|integer|min:0|max:60',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}