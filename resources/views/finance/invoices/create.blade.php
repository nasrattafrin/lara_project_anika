@extends('layouts.master')

@section('title', 'Create Invoice')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Create Invoice</h3></div></div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_title"><h2>Delivered orders waiting for an invoice</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr><th>Order #</th><th>Customer</th><th>Product</th><th class="text-right">Amount</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->customer->name ?? 'Walk-in' }}</td>
                            <td>{{ $order->items->first()->product_name ?? '—' }}</td>
                            <td class="text-right">৳{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <a href="{{ route('finance.invoices.create-for-order', $order) }}" class="btn btn-xs btn-primary">
                                    <i class="fa fa-file-text-o"></i> Create invoice
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No delivered orders are waiting for an invoice.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection