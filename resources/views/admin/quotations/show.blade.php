@extends('layouts.master')

@section('title', 'Quotation v' . $quotation->version)

@section('content')
    @php
        $order = $quotation->order;
        $lines = $quotation->breakdown['lines'] ?? [];
        $statusColor = ['sent' => 'info', 'accepted' => 'success', 'superseded' => 'default', 'rejected' => 'danger'][$quotation->status] ?? 'default';
        $canAccept = $quotation->status === 'sent' && $order->status === 'quoted' && !$quotation->isExpired();
    @endphp

    <div class="page-title">
        <div class="title_left">
            <h3>Quotation v{{ $quotation->version }} — {{ $order->order_number }}</h3>
        </div>
        <div class="title_right">
            <a href="{{ route('orders.show', $order) }}" class="btn btn-default pull-right">
                <i class="fa fa-arrow-left"></i> Back to order
            </a>
            <button onclick="window.print()" class="btn btn-info pull-right">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_title"><h2>Price Breakdown</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th><th class="text-right">Qty</th>
                                    <th class="text-right">Material</th><th class="text-right">Printing</th>
                                    <th class="text-right">Finishing</th><th class="text-right">Profit</th>
                                    <th class="text-right">Tax</th><th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lines as $line)
                                    <tr>
                                        <td>
                                            {{ $line['product_name'] }}<br>
                                            <small class="text-muted">{{ \App\Models\Machine::TYPES[$line['process_type']] ?? $line['process_type'] }}</small>
                                        </td>
                                        <td class="text-right">{{ number_format($line['quantity']) }}</td>
                                        <td class="text-right">৳{{ number_format($line['material'], 2) }}</td>
                                        <td class="text-right">৳{{ number_format($line['printing'], 2) }}</td>
                                        <td class="text-right">৳{{ number_format($line['finishing'], 2) }}</td>
                                        <td class="text-right">৳{{ number_format($line['profit'], 2) }}<br><small class="text-muted">{{ $line['profit_percent'] }}%</small></td>
                                        <td class="text-right">৳{{ number_format($line['tax'], 2) }}<br><small class="text-muted">{{ $line['tax_percent'] }}%</small></td>
                                        <td class="text-right"><strong>৳{{ number_format($line['total'], 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <table class="table" style="max-width:420px; margin-left:auto;">
                        <tr><td>Subtotal (cost)</td><td class="text-right">৳{{ number_format($quotation->subtotal, 2) }}</td></tr>
                        <tr><td>Profit</td><td class="text-right">৳{{ number_format($quotation->profit_amount, 2) }}</td></tr>
                        <tr><td>Tax</td><td class="text-right">৳{{ number_format($quotation->tax_amount, 2) }}</td></tr>
                        <tr><td>Calculated total</td><td class="text-right">৳{{ number_format($quotation->calculated_total, 2) }}</td></tr>
                        @if($quotation->override_reason)
                            <tr class="warning">
                                <td>Price override<br><small>{{ $quotation->override_reason }}</small></td>
                                <td class="text-right">৳{{ number_format($quotation->final_total, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="success">
                            <th>Final total</th>
                            <th class="text-right" style="font-size:18px;">৳{{ number_format($quotation->final_total, 2) }}</th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="x_panel">
                <div class="x_title"><h2>Details</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr>
                            <th>Status</th>
                            <td><span class="label label-{{ $statusColor }}">{{ ucfirst($quotation->status) }}</span></td>
                        </tr>
                        <tr><th>Version</th><td>v{{ $quotation->version }}</td></tr>
                        <tr>
                            <th>Valid until</th>
                            <td>
                                {{ $quotation->valid_until?->format('d M Y') ?? '—' }}
                                @if($quotation->status === 'sent' && $quotation->isExpired())
                                    <span class="label label-danger">Expired</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Created by</th><td>{{ $quotation->creator->name ?? '—' }}</td></tr>
                        <tr><th>Created at</th><td>{{ $quotation->created_at->format('d M Y H:i') }}</td></tr>
                        @if($quotation->status === 'accepted')
                            <tr><th>Accepted by</th><td>{{ $quotation->acceptor->name ?? '—' }}</td></tr>
                            <tr><th>Accepted at</th><td>{{ $quotation->accepted_at?->format('d M Y H:i') }}</td></tr>
                        @endif
                        @if($quotation->notes)
                            <tr><th>Notes</th><td>{{ $quotation->notes }}</td></tr>
                        @endif
                    </table>

                    @if($canAccept)
                        <form action="{{ route('quotations.accept', $quotation) }}" method="POST"
                              onsubmit="return confirm('Record customer acceptance and confirm this order?')">
                            @csrf
                            <button class="btn btn-success btn-block">
                                <i class="fa fa-check"></i> Accept Quotation
                            </button>
                        </form>
                    @elseif($quotation->status === 'sent' && $quotation->isExpired())
                        <div class="alert alert-warning">This quotation has expired. Generate a new version from the order page.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection