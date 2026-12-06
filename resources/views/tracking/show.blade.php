@extends('layouts.public')

@section('title', 'Order ' . $order->order_number)

@section('content')
    @php
        $labels = [
            'draft' => 'Request received',
            'quoted' => 'Quotation sent',
            'confirmed' => 'Order confirmed',
            'allocated' => 'Scheduled for production',
            'in_production' => 'Printing',
            'qc' => 'Quality check',
            'ready' => 'Ready for delivery',
            'delivered' => 'Delivered',
        ];
        $flow = \App\Models\Order::FLOW;
        $currentIndex = array_search($order->status, $flow);
        $cancelled = $order->status === 'cancelled';
        $badge = $cancelled ? 'bad' : ($order->status === 'delivered' ? 'ok' : 'run');
        $badgeText = $cancelled ? 'Cancelled' : ($labels[$order->status] ?? ucfirst($order->status));
    @endphp

    <div class="card">
        <div class="muted">{{ $order->tenant->name }}</div>
        <h1>Order {{ $order->order_number }}</h1>
        <span class="badge {{ $badge }}">{{ $badgeText }}</span>

        <table class="meta">
            @foreach($order->items as $item)
                <tr><td>{{ $item->product_name }}</td><td>{{ number_format($item->quantity) }} pcs</td></tr>
            @endforeach
            <tr>
                <td>Expected by</td>
                <td>{{ $order->deadline?->format('d M Y') ?? '—' }}</td>
            </tr>
            @if($order->status === 'delivered')
                <tr><td>Delivered on</td><td>{{ ($deliveredAt ?? $order->updated_at)->format('d M Y') }}</td></tr>
            @endif
            <tr><td>Last update</td><td>{{ $order->updated_at->format('d M Y H:i') }}</td></tr>
        </table>

        @if($cancelled)
            <div class="alert" style="margin-bottom:0;">This order was cancelled. Please contact the printing press for details.</div>
        @else
            <ul class="steps">
                @foreach($flow as $i => $stage)
                    <li class="{{ $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'current' : '') }}">
                        <span class="dot"></span>
                        {{ $labels[$stage] }}
                        @if($i === $currentIndex && $stage === 'ready')
                            <small>The printing press will contact you about delivery.</small>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <p class="muted" style="text-align:center; margin-top:14px;">
        <a href="{{ route('track.index') }}" style="color:#2a3f54;">Track another order</a>
    </p>
@endsection