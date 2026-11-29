<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\PricingRule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PricingRuleController extends Controller
{
    public function index()
    {
        $rules = PricingRule::orderBy('process_type')->get();

        return view('admin.pricing_rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.pricing_rules.create');
    }

    public function store(Request $request)
    {
        PricingRule::create($this->validated($request));

        return redirect()->route('pricing-rules.index')->with('success', 'Pricing rule added.');
    }

    public function edit(PricingRule $rule)
    {
        return view('admin.pricing_rules.edit', compact('rule'));
    }

    public function update(Request $request, PricingRule $rule)
    {
        $rule->update($this->validated($request, $rule));

        return redirect()->route('pricing-rules.index')->with('success', 'Pricing rule updated.');
    }

    public function destroy(PricingRule $rule)
    {
        $rule->delete();

        return redirect()->route('pricing-rules.index')->with('success', 'Pricing rule deleted.');
    }

    private function validated(Request $request, ?PricingRule $rule = null): array
    {
        $data = $request->validate([
            'process_type' => [
                'required',
                Rule::in(array_keys(Machine::TYPES)),
                Rule::unique('pricing_rules', 'process_type')
                    ->where('tenant_id', auth()->user()->tenant_id)
                    ->ignore($rule?->id),
            ],
            'material_cost' => 'required|numeric|min:0',
            'printing_cost' => 'required|numeric|min:0',
            'finishing_cost' => 'required|numeric|min:0',
            'profit_percent' => 'required|numeric|min:0|max:500',
            'tax_percent' => 'required|numeric|min:0|max:100',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}