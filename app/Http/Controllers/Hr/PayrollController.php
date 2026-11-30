<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Services\PayrollService;
use DomainException;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function __construct(private PayrollService $service) {}

    public function index()
    {
        $runs = PayrollRun::latest('period')->paginate(12);

        return view('hr.payroll.index', compact('runs'));
    }

    public function create()
    {
        return view('hr.payroll.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'period' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'working_days' => 'required|integer|min:1|max:31',
            'notes' => 'nullable|string|max:255',
        ]);

        if ($data['period'] > now()->format('Y-m')) {
            return back()->withInput()->with('error', 'You cannot run payroll for a future month.');
        }

        try {
            $run = $this->service->generate($data['period'], (int) $data['working_days'], $data['notes'] ?? null);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('hr.payroll.show', $run->id)
            ->with('success', 'Payroll draft created. Review the lines, then ask the press responsible to approve.');
    }

    public function show($id)
    {
        $run = PayrollRun::with(['items.unit', 'creator', 'approver', 'payer'])->findOrFail($id);

        return view('hr.payroll.show', compact('run'));
    }

    public function refresh($id)
    {
        return $this->act($id, fn ($run) => $this->service->refresh($run), 'Payroll refreshed from attendance.');
    }

    public function updateItem(Request $request, $itemId)
    {
        $data = $request->validate([
            'bonus' => 'required|numeric|min:0',
            'other_deduction' => 'required|numeric|min:0',
            'other_deduction_note' => 'nullable|string|max:255',
        ]);

        $item = PayrollItem::findOrFail($itemId);

        try {
            $this->service->updateItem(
                $item,
                (float) $data['bonus'],
                (float) $data['other_deduction'],
                $data['other_deduction_note'] ?? null
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('hr.payroll.show', $item->payroll_run_id)->with('success', 'Line updated.');
    }

    public function approve($id)
    {
        return $this->act($id, fn ($run) => $this->service->approve($run), 'Payroll approved.');
    }

    public function pay(Request $request, $id)
    {
        $data = $request->validate(['paid_at' => 'required|date|before_or_equal:today']);

        return $this->act(
            $id,
            fn ($run) => $this->service->markPaid($run, $data['paid_at']),
            'Payroll marked as paid. Expenses were posted for each unit.'
        );
    }

    public function destroy($id)
    {
        $run = PayrollRun::findOrFail($id);

        try {
            $this->service->deleteDraft($run);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('hr.payroll.index')->with('success', 'Draft payroll deleted.');
    }

    public function print($id)
    {
        $run = PayrollRun::with(['items.unit', 'tenant', 'creator', 'approver', 'payer'])->findOrFail($id);

        return view('hr.payroll.register', compact('run'));
    }

    public function payslip($itemId)
    {
        $item = PayrollItem::with(['run.tenant', 'unit'])->findOrFail($itemId);

        return view('hr.payroll.payslip', compact('item'));
    }

    private function act($id, callable $action, string $success)
    {
        $run = PayrollRun::findOrFail($id);

        try {
            $action($run);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('hr.payroll.show', $run->id)->with('success', $success);
    }
}