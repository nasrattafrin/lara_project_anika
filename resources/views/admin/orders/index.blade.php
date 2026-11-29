@extends('layouts.master')

@section('title', 'Orders')

@section('content')
    @php
        $statusColors = [
            'draft' => 'default', 'quoted' => 'info', 'confirmed' => 'primary',
            'allocated' => 'warning', 'in_production' => 'warning', 'qc' => 'warning',
            'ready' => 'info', 'delivered' => 'success', 'cancelled' => 'danger',
        ];
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Orders</h3></div>
        <div class="title_right">
            <a href="{{ route('orders.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i> New Order
            </a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>All Orders</h2>
                    <div class="pull-right">
                        <a href="{{ route('orders.index') }}" class="btn btn-xs btn-default">All</a>
                        @foreach(['draft', 'quoted', 'confirmed', 'allocated', 'in_production', 'delivered', 'cancelled'] as $s)
                            <a href="{{ route('orders.index', ['status' => $s]) }}"
                               class="btn btn-xs btn-{{ $statusColors[$s] }}">{{ ucfirst(str_replace('_', ' ', $s)) }}</a>
                        @endforeach
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->customer->name ?? 'Walk-in' }}</td>
                                    <td>{{ $order->items->first()->product_name ?? '—' }}</td>
                                    <td>{{ $order->deadline?->format('d M Y') ?? '—' }}</td>
                                    <td>
                                        <span class="label label-{{ $statusColors[$order->status] ?? 'default' }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($order->total_amount > 0)
                                            ৳{{ number_format($order->total_amount, 2) }}
                                        @else
                                            <span class="text-muted">Not quoted</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-info btn-xs">
                                            <i class="fa fa-eye"></i> View
                                        </a>
                                        @if($order->status === 'confirmed')
                                            <a href="{{ route('allocations.scorecard', $order) }}" class="btn btn-primary btn-xs">
                                                <i class="fa fa-calculator"></i> Scorecard
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">No orders found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection