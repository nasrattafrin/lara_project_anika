@extends('layouts.master')

@section('title', 'My Orders')

@section('content')
    @php
        $labels = [
            'draft' => 'Request received', 'quoted' => 'Quotation ready', 'confirmed' => 'Confirmed',
            'allocated' => 'Scheduled', 'in_production' => 'In production', 'qc' => 'Quality check',
            'ready' => 'Ready', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled',
        ];
        $colors = [
            'draft' => 'default', 'quoted' => 'info', 'confirmed' => 'primary',
            'allocated' => 'warning', 'in_production' => 'warning', 'qc' => 'warning',
            'ready' => 'info', 'delivered' => 'success', 'cancelled' => 'danger',
        ];
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>My Orders</h3></div>
        <div class="title_right">
            <a href="{{ route('portal.orders.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i> New Order
            </a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order #</th><th>Product</th><th>Deadline</th>
                        <th>Status</th><th>Amount</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->items->first()->product_name ?? '—' }}</td>
                            <td>{{ $order->deadline?->format('d M Y') ?? '—' }}</td>
                            <td>
                                <span class="label label-{{ $colors[$order->status] ?? 'default' }}">
                                    {{ $labels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                @if($order->total_amount > 0)
                                    ৳{{ number_format($order->total_amount, 2) }}
                                @else
                                    <span class="text-muted">Awaiting quotation</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('portal.orders.show', $order->id) }}" class="btn btn-xs btn-primary">
                                    <i class="fa fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">You have no orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $orders->links() }}
        </div>
    </div>
@endsection