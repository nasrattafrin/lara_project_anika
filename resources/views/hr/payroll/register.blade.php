@extends('layouts.print')

@section('title', 'Payroll register ' . $run->period)

@section('content')
    @php $byUnit = $run->items->groupBy(fn ($i) => $i->unit->name ?? 'No unit'); @endphp

    <div class="head">
        <div>
            <h2 style="margin:0;">{{ $run->tenant->name ?? 'Printing Press' }}</h2>
            <div class="muted">Payroll register</div>
        </div>
        <div style="text-align:right;">
            <h1>{{ $run->periodLabel() }}</h1>
            <div class="muted">Status: {{ ucfirst($run->status) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Code</th><th>Employee</th><th>Unit</th>
                <th class="r">Basic</th><th class="r">Allow.</th><th class="r">OT</th><th class="r">Bonus</th>
                <th class="r">Gross</th><th class="r">Deductions</th><th class="r">Net</th>
            </tr>
        </thead>
        <tbody>
            @foreach($run->items as $i)
                <tr>
                    <td>{{ $i->employee_code }}</td>
                    <td>{{ $i->employee_name }}</td>
                    <td>{{ $i->unit->name ?? '—' }}</td>
                    <td class="r">{{ number_format($i->basic, 2) }}</td>
                    <td class="r">{{ number_format($i->allowance, 2) }}</td>
                    <td class="r">{{ number_format($i->overtime_pay, 2) }}</td>
                    <td class="r">{{ number_format($i->bonus, 2) }}</td>
                    <td class="r">{{ number_format($i->gross, 2) }}</td>
                    <td class="r">{{ number_format($i->total_deductions, 2) }}</td>
                    <td class="r">{{ number_format($i->net, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="7">Total</td>
                <td class="r">{{ number_format($run->total_gross, 2) }}</td>
                <td class="r">{{ number_format($run->total_deductions, 2) }}</td>
                <td class="r">{{ number_format($run->total_net, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <strong>Net pay by unit</strong>
    <table style="max-width:420px;">
        @foreach($byUnit as $unitName => $items)
            <tr><td>{{ $unitName }} ({{ $items->count() }})</td><td class="r">৳{{ number_format($items->sum('net'), 2) }}</td></tr>
        @endforeach
    </table>

    <div class="muted">
        Prepared by {{ $run->creator->name ?? '—' }}
        @if($run->approved_at) &middot; Approved by {{ $run->approver->name ?? '—' }}, {{ $run->approved_at->format('d M Y') }} @endif
        @if($run->paid_at) &middot; Paid on {{ $run->paid_at->format('d M Y') }} @endif
    </div>

    <div class="sign">
        <div>Prepared by (Accountant)</div>
        <div>Approved by (Press responsible)</div>
        <div>Received by</div>
    </div>
@endsection