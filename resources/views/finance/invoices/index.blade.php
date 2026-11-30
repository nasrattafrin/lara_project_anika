@extends('layouts.master')

@section('title', 'Invoices')

@section('content')
    @php
        $colors = ['issued' => 'info', 'partially_paid' => 'warning', 'paid' => 'success', 'cancelled' => 'default'];
        $labels = ['issued' => 'Unpaid', 'partially_paid' => 'Partially paid', 'paid' => 'Paid', 'cancelled' => 'Void'];
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Invoices</h3></div>
        <div class="title_right">
            @if(auth()->user()->role === 'accountant')
                <a href="{{ route('finance.invoices.create') }}" class="btn btn-primary pull-right">
                    <i class="fa fa-plus"></i> Create Invoice
                </a>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>All Invoices</h2>
            <div class="pull-right">
                <a href="{{ route('finance.invoices.index') }}" class="btn btn-xs btn-default">All</a>
                <a href="{{ route('finance.invoices.index', ['status' => 'issued']) }}" class="btn btn-xs btn-info">Unpaid</a>
                <a href="{{ route('finance.invoices.index', ['status' => 'partially_paid']) }}" class="btn btn-xs btn-warning">Partially paid</a>
                <a href="{{ route('finance.invoices.index', ['status' => 'overdue']) }}" class="btn btn-xs btn-danger">Overdue</a>
                <a href="{{ route('finance.invoices.index', ['status' => 'paid']) }}" class="btn btn-xs btn-success">Paid</a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Invoice #</th><th>Customer</th><th>Order</th><th>Due date</th>
                        <th class="text-right">Total</th><th class="text-right">Balance</th><th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td><strong>{{ $inv->invoice_number }}</strong></td>
                            <td>{{ $inv->customer->name ?? 'Walk-in' }}</td>
                            <td>{{ $inv->order->order_number ?? '—' }}</td>
                            <td>
                                {{ $inv->due_date->format('d M Y') }}
                                @if($inv->isOverdue())
                                    <span class="label label-danger">{{ $inv->daysOverdue() }}d overdue</span>
                                @endif
                            </td>
                            <td class="text-right">৳{{ number_format($inv->total, 2) }}</td>
                            <td class="text-right">৳{{ number_format($inv->balance(), 2) }}</td>
                            <td><span class="label label-{{ $colors[$inv->status] ?? 'default' }}">{{ $labels[$inv->status] ?? $inv->status }}</span></td>
                            <td>
                                <a href="{{ route('finance.invoices.show', $inv) }}" class="btn btn-xs btn-primary">Open</a>
                                <a href="{{ route('finance.invoices.print', $inv) }}" target="_blank" class="btn btn-xs btn-info">
                                    <i class="fa fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $invoices->links() }}
        </div>
    </div>
@endsection