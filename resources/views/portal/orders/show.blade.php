@extends('layouts.master')

@section('title', 'Order ' . $order->order_number)

@section('content')
    @php
        $labels = [
            'draft' => 'Request received', 'quoted' => 'Quotation ready', 'confirmed' => 'Confirmed',
            'allocated' => 'Scheduled', 'in_production' => 'In production', 'qc' => 'Quality check',
            'ready' => 'Ready', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled',
        ];
        $flow = \App\Models\Order::FLOW;
        $currentIndex = array_search($order->status, $flow);
        $quote = $order->quotations->whereIn('status', ['sent', 'accepted'])->first();
        $canAccept = $quote && $quote->status === 'sent' && $order->status === 'quoted' && !$quote->isExpired();
        $lines = $quote ? ($quote->breakdown['lines'] ?? []) : [];
        $adjustment = $quote ? round((float) $quote->final_total - (float) $quote->calculated_total, 2) : 0;
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Order {{ $order->order_number }}</h3></div>
        <div class="title_right">
            <a href="{{ route('portal.orders.index') }}" class="btn btn-default pull-right">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            @if($order->status === 'delivered')
                <form action="{{ route('portal.orders.reorder', $order->id) }}" method="POST" class="pull-right"
                      style="margin-right:5px;">
                    @csrf
                    <button class="btn btn-success"><i class="fa fa-repeat"></i> Reorder</button>
                </form>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    {{-- Status tracker --}}
    <div class="x_panel">
        <div class="x_content text-center">
            @if($order->status === 'cancelled')
                <span class="label label-danger" style="font-size:14px; padding:8px 14px;">Cancelled</span>
                <p class="text-muted" style="margin-top:10px;">{{ $order->cancel_reason }}</p>
            @else
                @foreach($flow as $i => $stage)
                    <span class="label label-{{ $i < $currentIndex ? 'success' : ($i == $currentIndex ? 'primary' : 'default') }}"
                          style="font-size:13px; padding:7px 12px; margin:2px; display:inline-block;">
                        {{ $labels[$stage] }}
                    </span>
                    @if(!$loop->last) <i class="fa fa-angle-right text-muted"></i> @endif
                @endforeach
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Order Details</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr><th>Order #</th><td>{{ $order->order_number }}</td></tr>
                        <tr><th>Status</th><td>{{ $labels[$order->status] ?? ucfirst($order->status) }}</td></tr>
                        <tr><th>Needed by</th><td>{{ $order->deadline?->format('d M Y') ?? '—' }}</td></tr>
                        <tr>
                            <th>Total</th>
                            <td>
                                @if($order->total_amount > 0)
                                    ৳{{ number_format($order->total_amount, 2) }}
                                @else
                                    <span class="text-muted">Awaiting quotation</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Notes</th><td>{{ $order->notes ?: '—' }}</td></tr>
                    </table>

                    @if(in_array($order->status, ['draft', 'quoted']))
                        <form action="{{ route('portal.orders.cancel', $order->id) }}" method="POST"
                              onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="cancel_reason" class="form-control"
                                       placeholder="Reason for cancelling" required>
                                <span class="input-group-btn">
                                    <button class="btn btn-danger"><i class="fa fa-ban"></i> Cancel Order</button>
                                </span>
                            </div>
                        </form>
                    @endif
                     @php
                        $invoice = \App\Models\OrderInvoice::where('order_id', $order->id)->where('status', '!=', 'cancelled')->first();
                    @endphp
                    @if($invoice)
                        <a href="{{ route('portal.invoices.show', $invoice->id) }}" class="btn btn-info">
                            <i class="fa fa-file-text"></i> View Invoice {{ $invoice->invoice_number }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Items</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-striped">
                        <thead><tr><th>Product</th><th>Type</th><th>Qty</th></tr></thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ \App\Models\Machine::TYPES[$item->process_type] ?? '—' }}</td>
                                    <td>{{ number_format($item->quantity) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Quotation (customer sees prices, not the internal cost split) --}}
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title"><h2>Quotation</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    @if(!$quote)
                        @if($order->status === 'cancelled')
                            <p class="text-muted">This order was cancelled.</p>
                        @else
                            <div class="alert alert-info" style="margin-bottom:0;">
                                Your request has been received. The printing press will send you a quotation soon.
                            </div>
                        @endif
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-right">Qty</th>
                                        <th class="text-right">Price (excl. tax)</th>
                                        <th class="text-right">Tax</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lines as $line)
                                        <tr>
                                            <td>{{ $line['product_name'] }}</td>
                                            <td class="text-right">{{ number_format($line['quantity']) }}</td>
                                            <td class="text-right">৳{{ number_format($line['total'] - $line['tax'], 2) }}</td>
                                            <td class="text-right">৳{{ number_format($line['tax'], 2) }}</td>
                                            <td class="text-right">৳{{ number_format($line['total'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                    @if($adjustment != 0)
                                        <tr>
                                            <td colspan="4" class="text-right">Special adjustment</td>
                                            <td class="text-right">{{ $adjustment < 0 ? '-' : '+' }}৳{{ number_format(abs($adjustment), 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr class="success">
                                        <th colspan="4" class="text-right">Total payable</th>
                                        <th class="text-right" style="font-size:16px;">৳{{ number_format($quote->final_total, 2) }}</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="text-muted">
                            Quotation v{{ $quote->version }}
                            @if($quote->valid_until)
                                &middot; valid until {{ $quote->valid_until->format('d M Y') }}
                                @if($quote->status === 'sent' && $quote->isExpired())
                                    <span class="label label-danger">Expired</span>
                                @endif
                            @endif
                        </p>

                        @if($quote->status === 'accepted')
                            <div class="alert alert-success" style="margin-bottom:0;">
                                You accepted this quotation on {{ $quote->accepted_at?->format('d M Y H:i') }}.
                            </div>
                        @elseif($canAccept)
                            <form action="{{ route('portal.quotations.accept', $quote->id) }}" method="POST"
                                  onsubmit="return confirm('Accept this quotation and confirm the order?')">
                                @csrf
                                <button class="btn btn-success"><i class="fa fa-check"></i> Accept Quotation</button>
                            </form>
                        @elseif($quote->status === 'sent' && $quote->isExpired())
                            <div class="alert alert-warning" style="margin-bottom:0;">
                                This quotation has expired. Please ask the printing press for a new one.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @include('partials.order_files', ['order' => $order])
        </div>
    </div>
@endsection