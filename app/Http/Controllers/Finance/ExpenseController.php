<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->input('month'))
            ? $request->input('month')
            : today()->format('Y-m');

        $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
        $range = [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()];

        $base = Expense::whereBetween('expense_date', $range)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category));

        $expenses = (clone $base)->with(['unit', 'creator'])
            ->orderByDesc('expense_date')->orderByDesc('id')->paginate(20)->withQueryString();

        $byCategory = Expense::whereBetween('expense_date', $range)
            ->selectRaw('category, SUM(amount) as total')->groupBy('category')->pluck('total', 'category');

        $total = (float) $byCategory->sum();

        return view('finance.expenses.index', compact('expenses', 'byCategory', 'total', 'month'));
    }

    public function create()
    {
        $units = Unit::where('status', 'active')->orderBy('name')->get();

        return view('finance.expenses.create', compact('units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Payroll expenses are posted automatically when a payroll is paid
            'category' => ['required', Rule::in(array_diff(array_keys(Expense::CATEGORIES), ['payroll']))],
            'unit_id' => [
                'nullable',
                Rule::exists('units', 'id')->where('tenant_id', auth()->user()->tenant_id)->whereNull('deleted_at'),
            ],
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date|before_or_equal:today',
            'description' => 'required|string|max:255',
            'reference' => 'nullable|string|max:100',
        ]);

        Expense::create($data + [
            'tenant_id' => auth()->user()->tenant_id,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('finance.expenses.index', ['month' => substr($data['expense_date'], 0, 7)])
            ->with('success', 'Expense saved.');
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);

        if ($expense->payroll_run_id) {
            return back()->with('error', 'Payroll expenses cannot be deleted.');
        }

        $expense->delete();

        return back()->with('success', 'Expense deleted.');
    }
}