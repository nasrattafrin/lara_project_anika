@extends('layouts.master')

@section('title', 'Expenses')

@section('content')
    <div class="page-title">
        <div class="title_left"><h3>Expenses</h3></div>
        <div class="title_right">
            @if(auth()->user()->role === 'accountant')
                <a href="{{ route('finance.expenses.create') }}" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Add Expense</a>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-4">
            <div class="x_panel">
                <div class="x_title"><h2>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $month . '-01')->format('F Y') }}</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <form method="GET" class="form-inline" style="margin-bottom:12px;">
                        <input type="month" name="month" class="form-control" value="{{ $month }}">
                        <button class="btn btn-default">Show</button>
                    </form>
                    <table class="table">
                        @foreach($byCategory as $cat => $amount)
                            <tr>
                                <td><a href="{{ route('finance.expenses.index', ['month' => $month, 'category' => $cat]) }}">{{ \App\Models\Expense::CATEGORIES[$cat] ?? $cat }}</a></td>
                                <td class="text-right">৳{{ number_format($amount, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr><th>Total</th><th class="text-right">৳{{ number_format($total, 2) }}</th></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_content">
                    <table class="table table-striped">
                        <thead><tr><th>Date</th><th>Category</th><th>Unit</th><th>Description</th><th class="text-right">Amount</th><th></th></tr></thead>
                        <tbody>
                            @forelse($expenses as $x)
                                <tr>
                                    <td>{{ $x->expense_date->format('d M Y') }}</td>
                                    <td>{{ \App\Models\Expense::CATEGORIES[$x->category] ?? $x->category }}</td>
                                    <td>{{ $x->unit->name ?? '—' }}</td>
                                    <td>{{ $x->description }}@if($x->reference)<br><small class="text-muted">{{ $x->reference }}</small>@endif</td>
                                    <td class="text-right">৳{{ number_format($x->amount, 2) }}</td>
                                    <td>
                                        @if(auth()->user()->role === 'accountant' && !$x->payroll_run_id)
                                            <form action="{{ route('finance.expenses.destroy', $x->id) }}" method="POST"
                                                  onsubmit="return confirm('Delete this expense?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">No expenses in this month.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $expenses->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection