<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\LeaveService;
use DomainException;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function __construct(private LeaveService $service) {}

    public function index(Request $request)
    {
        $query = LeaveRequest::with('employee.unit')
            ->whereIn('employee_id', Employee::visibleTo(auth()->user())->select('id'))
            ->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->paginate(15)->withQueryString();

        return view('hr.leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::visibleTo(auth()->user())->where('status', 'active')->orderBy('name')->get();

        return view('hr.leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|integer',
            'type' => 'required|in:paid,unpaid',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:255',
        ]);

        $employee = Employee::visibleTo(auth()->user())->findOrFail($data['employee_id']);

        try {
            $this->service->request($employee, $data['type'], $data['start_date'], $data['end_date'], $data['reason']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('hr.leaves.index')->with('success', 'Leave request sent for approval.');
    }

    public function approve(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $data = $request->validate(['decision_note' => 'nullable|string|max:255']);

        try {
            $this->service->approve($leave, $data['decision_note'] ?? null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Leave approved. The days were added to the attendance sheet.');
    }

    public function reject(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $data = $request->validate(['decision_note' => 'required|string|max:255']);

        try {
            $this->service->reject($leave, $data['decision_note']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Leave rejected.');
    }
}