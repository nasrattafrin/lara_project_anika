@extends('layouts.master')

@section('title', 'Create Invoice')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Invoice for {{ $order->order_number }}</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Order</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr><th>Customer</th><td>{{ $order->customer->name ?? 'Walk-in' }}</td></tr>
                        <tr><th>Product</th><td>{{ $order->items->first()->product_name ?? '—' }}</td></tr>
                        <tr><th>Accepted price</th><td><strong>৳{{ number_format($order->total_amount, 2) }}</strong></td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Terms</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif
                    <form action="{{ route('finance.invoices.store', $order) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Payment due in (days) <span class="text-danger">*</span></label>
                            <input type="number" name="due_days" class="form-control" min="0" max="365" value="{{ old('due_days', 15) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Discount (৳)</label>
                            <input type="number" step="0.01" min="0" name="discount" class="form-control" value="{{ old('discount', 0) }}">
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                        <button class="btn btn-success"><i class="fa fa-check"></i> Create Invoice</button>
                        <a href="{{ route('finance.invoices.create') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection