@extends('layouts.master')

@section('title', 'Payroll')

@section('content')
    @php $colors = ['draft' => 'default', 'approved' => 'info', 'paid' => 'success']; @endphp

    <div class="page-title">
        <div class="title_left"><h3>Payroll</h3></div>
        <div class="title_right">
            @if(auth()->user()->role === 'accountant')
                <a href="{{ route('hr.payroll.create') }}" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> New Payroll</a>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr><th>Period</th><th>Working days</th><th class="text-right">Gross</th><th class="text-right">Deductions</th><th class="text-right">Net pay</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($runs as $r)
                        <tr>
                            <td><strong>{{ $r->periodLabel() }}</strong></td>
                            <td>{{ $r->working_days }}</td>
                            <td class="text-right">৳{{ number_format($r->total_gross, 2) }}</td>
                            <td class="text-right">৳{{ number_format($r->total_deductions, 2) }}</td>
                            <td class="text-right"><strong>৳{{ number_format($r->total_net, 2) }}</strong></td>
                            <td><span class="label label-{{ $colors[$r->status] ?? 'default' }}">{{ ucfirst($r->status) }}</span></td>
                            <td><a href="{{ route('hr.payroll.show', $r->id) }}" class="btn btn-xs btn-primary">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No payroll runs yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $runs->links() }}
        </div>
    </div>
@endsection