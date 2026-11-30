@extends('layouts.print')

@section('title', 'Payslip ' . $item->employee_name)

@section('content')
    @php $run = $item->run; @endphp

    <div class="head">
        <div>
            <h2 style="margin:0;">{{ $run->tenant->name ?? 'Printing Press' }}</h2>
            <div class="muted">Payslip</div>
        </div>
        <div style="text-align:right;">
            <h1>{{ $run->periodLabel() }}</h1>
            <div class="muted">
                {{ $run->status === 'paid' ? 'Paid on ' . $run->paid_at?->format('d M Y') : 'Not paid yet (' . ucfirst($run->status) . ')' }}
            </div>
        </div>
    </div>

    <table>
        <tr><td><strong>Employee</strong></td><td>{{ $item->employee_name }} ({{ $item->employee_code }})</td>
            <td><strong>Designation</strong></td><td>{{ $item->designation }}</td></tr>
        <tr><td><strong>Unit</strong></td><td>{{ $item->unit->name ?? '—' }}</td>
            <td><strong>Working days</strong></td><td>{{ $run->working_days }}</td></tr>
    </table>

    <table>
        <thead><tr><th>Earnings</th><th class="r">Amount</th></tr></thead>
        <tbody>
            <tr><td>Basic salary</td><td class="r">৳{{ number_format($item->basic, 2) }}</td></tr>
            <tr><td>Allowance</td><td class="r">৳{{ number_format($item->allowance, 2) }}</td></tr>
            <tr><td>Overtime ({{ (float) $item->overtime_hours }} hours)</td><td class="r">৳{{ number_format($item->overtime_pay, 2) }}</td></tr>
            <tr><td>Bonus</td><td class="r">৳{{ number_format($item->bonus, 2) }}</td></tr>
            <tr class="total"><td>Gross pay</td><td class="r">৳{{ number_format($item->gross, 2) }}</td></tr>
        </tbody>
    </table>

    <table>
        <thead><tr><th>Deductions</th><th class="r">Amount</th></tr></thead>
        <tbody>
            <tr>
                <td>Absence ({{ (float) $item->absent_days }} absent, {{ (float) $item->unpaid_leave_days }} unpaid leave day(s))</td>
                <td class="r">৳{{ number_format($item->absence_deduction, 2) }}</td>
            </tr>
            <tr>
                <td>Other{{ $item->other_deduction_note ? ': ' . $item->other_deduction_note : '' }}</td>
                <td class="r">৳{{ number_format($item->other_deduction, 2) }}</td>
            </tr>
            <tr class="total"><td>Total deductions</td><td class="r">৳{{ number_format($item->total_deductions, 2) }}</td></tr>
        </tbody>
    </table>

    <table>
        <tr class="net"><td>Net pay</td><td class="r">৳{{ number_format($item->net, 2) }}</td></tr>
    </table>

    <div class="sign">
        <div>Employee signature</div>
        <div>Accountant</div>
        <div>Press responsible</div>
    </div>
@endsection