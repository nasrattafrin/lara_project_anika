@extends('layouts.master')

@section('title', 'My Invoices')

@section('content')
    @php
        $colors = ['issued' => 'info', 'partially_paid' => 'warning', 'paid' => 'success'];
        $labels = ['issued' => 'Unpaid', 'partially_paid' => 'Partially paid', 'paid' => 'Paid'];
    @endphp

    <div class="page-title"><div class="title_left"><h3>My Invoices</h3></div></div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr><th>Invoice #</th><th>Order</th><th>Due date</th><th class="text-right">Total</th><th class="text-right">Balance</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td><strong>{{ $inv->invoice_number }}</strong></td>
                            <td>{{ $inv->order->order_number ?? '—' }}</td>
                            <td>
                                {{ $inv->due_date->format('d M Y') }}
                                @if($inv->isOverdue())<span class="label label-danger">Overdue</span>@endif
                            </td>
                            <td class="text-right">৳{{ number_format($inv->total, 2) }}</td>
                            <td class="text-right">৳{{ number_format($inv->balance(), 2) }}</td>
                            <td><span class="label label-{{ $colors[$inv->status] ?? 'default' }}">{{ $labels[$inv->status] ?? $inv->status }}</span></td>
                            <td>
                                <a href="{{ route('portal.invoices.show', $inv->id) }}" class="btn btn-xs btn-primary">
                                    <i class="fa fa-print"></i> View / Print
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">You have no invoices yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $invoices->links() }}
        </div>
    </div>
@endsection