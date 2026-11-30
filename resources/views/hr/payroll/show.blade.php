@extends('layouts.master')

@section('title', 'Payroll ' . $run->periodLabel())

@section('content')
    @php
        $role = auth()->user()->role;
        $isAccountant = $role === 'accountant';
        $isPress = $role === 'press_responsible';
        $steps = ['draft' => 'Draft', 'approved' => 'Approved', 'paid' => 'Paid'];
        $keys = array_keys($steps);
        $current = array_search($run->status, $keys);
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Payroll: {{ $run->periodLabel() }}</h3></div>
        <div class="title_right">
            <a href="{{ route('hr.payroll.index') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Back</a>
            <a href="{{ route('hr.payroll.print', $run->id) }}" target="_blank" class="btn btn-info pull-right"><i class="fa fa-print"></i> Print register</a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content text-center">
            @foreach($steps as $key => $label)
                @php $i = array_search($key, $keys); @endphp
                <span class="label label-{{ $i < $current || $run->status === 'paid' ? 'success' : ($i == $current ? 'primary' : 'default') }}"
                      style="font-size:13px; padding:7px 14px; margin:2px; display:inline-block;">{{ $label }}</span>
                @if(!$loop->last) <i class="fa fa-angle-right text-muted"></i> @endif
            @endforeach
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-sm-6"><div class="x_panel text-center"><div class="x_content"><div class="text-muted">Gross</div><div style="font-size:20px;font-weight:bold;">৳{{ number_format($run->total_gross, 2) }}</div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="x_panel text-center"><div class="x_content"><div class="text-muted">Deductions</div><div style="font-size:20px;font-weight:bold;" class="text-danger">৳{{ number_format($run->total_deductions, 2) }}</div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="x_panel text-center"><div class="x_content"><div class="text-muted">Net pay</div><div style="font-size:20px;font-weight:bold;" class="text-success">৳{{ number_format($run->total_net, 2) }}</div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="x_panel text-center"><div class="x_content"><div class="text-muted">Working days</div><div style="font-size:20px;font-weight:bold;">{{ $run->working_days }}</div></div></div></div>
    </div>

    <div class="x_panel">
        <div class="x_content">
            @if($run->status === 'draft')
                <div style="margin-bottom:12px;">
                    @if($isAccountant)
                        <form action="{{ route('hr.payroll.refresh', $run->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-default"><i class="fa fa-refresh"></i> Refresh from attendance</button>
                        </form>
                        <form action="{{ route('hr.payroll.destroy', $run->id) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this draft payroll?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger"><i class="fa fa-trash"></i> Delete draft</button>
                        </form>
                    @endif
                    @if($isPress)
                        <form action="{{ route('hr.payroll.approve', $run->id) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Approve this payroll? It can not be edited after approval.')">
                            @csrf
                            <button class="btn btn-success"><i class="fa fa-check"></i> Approve payroll</button>
                        </form>
                    @endif
                    @if($isAccountant)
                        <span class="text-muted" style="margin-left:8px;">The press responsible must approve this draft.</span>
                    @endif
                </div>
            @elseif($run->status === 'approved')
                <p class="text-muted">
                    Approved by {{ $run->approver->name ?? '—' }} on {{ $run->approved_at?->format('d M Y H:i') }}.
                </p>
                @if($isAccountant)
                    <form action="{{ route('hr.payroll.pay', $run->id) }}" method="POST" class="form-inline"
                          onsubmit="return confirm('Mark this payroll as paid? Expenses will be posted.')">
                        @csrf
                        <input type="date" name="paid_at" class="form-control" value="{{ today()->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}" required>
                        <button class="btn btn-success"><i class="fa fa-money"></i> Mark as paid</button>
                    </form>
                @endif
            @else
                <p class="text-success">
                    Paid on {{ $run->paid_at?->format('d M Y') }} by {{ $run->payer->name ?? '—' }}.
                    Expenses were posted to the expense ledger.
                </p>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Employee</th><th>Unit</th>
                            <th class="text-right">Basic</th><th class="text-right">Allow.</th>
                            <th class="text-right">OT pay</th><th class="text-right">Bonus</th>
                            <th class="text-right">Absence</th><th class="text-right">Other ded.</th>
                            <th class="text-right">Net</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($run->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->employee_name }}</strong><br>
                                    <small class="text-muted">{{ $item->employee_code }}</small>
                                </td>
                                <td>{{ $item->unit->name ?? '—' }}</td>
                                <td class="text-right">{{ number_format($item->basic, 2) }}</td>
                                <td class="text-right">{{ number_format($item->allowance, 2) }}</td>
                                <td class="text-right">
                                    {{ number_format($item->overtime_pay, 2) }}
                                    <br><small class="text-muted">{{ (float) $item->overtime_hours }} h</small>
                                </td>
                                <td class="text-right">{{ number_format($item->bonus, 2) }}</td>
                                <td class="text-right">
                                    {{ number_format($item->absence_deduction, 2) }}
                                    <br><small class="text-muted">{{ (float) $item->absent_days + (float) $item->unpaid_leave_days }} day(s)</small>
                                </td>
                                <td class="text-right">{{ number_format($item->other_deduction, 2) }}</td>
                                <td class="text-right"><strong>{{ number_format($item->net, 2) }}</strong></td>
                                <td>
                                    <a href="{{ route('hr.payroll.payslip', $item->id) }}" target="_blank" class="btn btn-xs btn-info" title="Payslip">
                                        <i class="fa fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                            @if($run->status === 'draft' && $isAccountant)
                                <tr>
                                    <td colspan="10" style="background:#fafafa;">
                                        <form action="{{ route('hr.payroll.items.update', $item->id) }}" method="POST"
                                              style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                            @csrf @method('PUT')
                                            <small class="text-muted">Adjust {{ $item->employee_name }}:</small>
                                            <input type="number" step="0.01" min="0" name="bonus" value="{{ $item->bonus }}" class="form-control input-sm" style="width:110px;" title="Bonus">
                                            <input type="number" step="0.01" min="0" name="other_deduction" value="{{ $item->other_deduction }}" class="form-control input-sm" style="width:110px;" title="Other deduction">
                                            <input type="text" name="other_deduction_note" value="{{ $item->other_deduction_note }}" class="form-control input-sm" style="width:220px;" placeholder="Deduction note (advance, fine)">
                                            <button class="btn btn-xs btn-primary">Save</button>
                                            <small class="text-muted">Bonus / other deduction</small>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection