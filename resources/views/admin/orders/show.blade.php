@extends('layouts.master')

@section('title', 'Order ' . $order->order_number)

@section('content')
    @php
        $statusColors = [
            'draft' => 'default', 'quoted' => 'info', 'confirmed' => 'primary',
            'allocated' => 'warning', 'in_production' => 'warning', 'qc' => 'warning',
            'ready' => 'info', 'delivered' => 'success', 'cancelled' => 'danger',
        ];
        $quoteColors = ['sent' => 'info', 'accepted' => 'success', 'superseded' => 'default', 'rejected' => 'danger'];
        $flow = \App\Models\Order::FLOW;
        $currentIndex = array_search($order->status, $flow);
        $activeQuote = $order->quotations->firstWhere('status', 'sent');
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Order {{ $order->order_number }}</h3></div>
        <div class="title_right">
            <a href="{{ route('orders.index') }}" class="btn btn-default pull-right">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            @if(in_array($order->status, ['draft', 'quoted', 'confirmed']))
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-info pull-right">
                    <i class="fa fa-pencil"></i> Edit
                </a>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    {{-- Lifecycle tracker --}}
    <div class="x_panel">
        <div class="x_content text-center">
            @if($order->status === 'cancelled')
                <span class="label label-danger" style="font-size:14px; padding:8px 14px;">Cancelled</span>
                <p class="text-muted" style="margin-top:10px;">
                    {{ $order->cancelled_at?->format('d M Y H:i') }} — {{ $order->cancel_reason }}
                </p>
            @else
                @foreach($flow as $i => $stage)
                    <span class="label label-{{ $i < $currentIndex ? 'success' : ($i == $currentIndex ? 'primary' : 'default') }}"
                          style="font-size:13px; padding:7px 12px; margin:2px; display:inline-block;">
                        {{ ucfirst(str_replace('_', ' ', $stage)) }}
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
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="label label-{{ $statusColors[$order->status] ?? 'default' }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Customer</th>
                            <td>
                                @if($order->customer)
                                    {{ $order->customer->name }}
                                    @if($order->customer->company_name)<br><small class="text-muted">{{ $order->customer->company_name }}</small>@endif
                                    @if($order->customer->phone)<br><small class="text-muted">{{ $order->customer->phone }}</small>@endif
                                @else
                                    <span class="text-muted">Walk-in</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Deadline</th><td>{{ $order->deadline?->format('d M Y') ?? '—' }}</td></tr>
                        <tr>
                            <th>Total</th>
                            <td>
                                @if($order->total_amount > 0)
                                    ৳{{ number_format($order->total_amount, 2) }}
                                @else
                                    <span class="text-muted">Not quoted yet</span>
                                @endif
                            </td>
                        </tr>
                            <tr>
                            <th>Invoice</th>
                            <td>
                                @if($order->invoice)
                                    <a href="{{ route('finance.invoices.show', $order->invoice) }}">{{ $order->invoice->invoice_number }}</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Notes</th><td>{{ $order->notes ?: '—' }}</td></tr>
                    </table>

                    @if($order->status === 'confirmed')
                        <a href="{{ route('allocations.scorecard', $order) }}" class="btn btn-primary">
                            <i class="fa fa-calculator"></i> View Allocation Scorecard
                        </a>
                    @endif

                    @if($activeQuote && $order->status === 'quoted')
                        <form action="{{ route('quotations.accept', $activeQuote) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Record customer acceptance and confirm this order?')">
                            @csrf
                            <button class="btn btn-success">
                                <i class="fa fa-check"></i> Accept Quotation v{{ $activeQuote->version }}
                            </button>
                        </form>
                    @endif

                    @if($order->canCancel())
                        <hr>
                        <form action="{{ route('orders.cancel', $order) }}" method="POST"
                              onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="cancel_reason" class="form-control"
                                       placeholder="Cancellation reason" required>
                                <span class="input-group-btn">
                                    <button class="btn btn-danger"><i class="fa fa-ban"></i> Cancel Order</button>
                                </span>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Items</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-striped">
                        <thead>
                            <tr><th>Product</th><th>Type</th><th>Qty</th><th>Unit price</th><th>Total</th></tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ \App\Models\Machine::TYPES[$item->process_type] ?? '—' }}</td>
                                    <td>{{ number_format($item->quantity) }}</td>
                                    <td>৳{{ number_format($item->unit_price, 2) }}</td>
                                    <td>৳{{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5">No items.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Quotation --}}
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title"><h2>Quotation</h2><div class="clearfix"></div></div>
                <div class="x_content">

                    @if(in_array($order->status, ['draft', 'quoted']))
                        <form action="{{ route('quotations.store', $order) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Price override (৳, optional)</label>
                                        <input type="number" step="0.01" min="1" name="override_total"
                                               class="form-control" value="{{ old('override_total') }}"
                                               placeholder="Leave empty to use the calculated price">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Override reason</label>
                                        <input type="text" name="override_reason" class="form-control"
                                               value="{{ old('override_reason') }}" placeholder="Required if you override the price">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Notes</label>
                                        <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label><br>
                                    <button class="btn btn-primary btn-block">
                                        <i class="fa fa-file-text-o"></i>
                                        {{ $order->quotations->isEmpty() ? 'Generate' : 'Revise' }}
                                    </button>
                                </div>
                            </div>
                            @if ($errors->any())
                                <div class="alert alert-danger" style="margin-bottom:0;">
                                    <ul style="margin-bottom:0;">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                                </div>
                            @endif
                        </form>
                        <hr>
                    @endif

                    @if($order->quotations->isEmpty())
                        <p class="text-muted">No quotation yet.</p>
                    @else
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Version</th><th>Total</th><th>Status</th>
                                    <th>Valid until</th><th>Created by</th><th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->quotations as $q)
                                    <tr>
                                        <td>v{{ $q->version }}</td>
                                        <td>৳{{ number_format($q->final_total, 2) }}</td>
                                        <td>
                                            <span class="label label-{{ $quoteColors[$q->status] ?? 'default' }}">
                                                {{ ucfirst($q->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $q->valid_until?->format('d M Y') ?? '—' }}</td>
                                        <td>{{ $q->creator->name ?? '—' }}</td>
                                        <td>
                                            <a href="{{ route('quotations.show', $q) }}" class="btn btn-xs btn-primary">Open</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
        @php
        $trackUrl = $order->tracking_code ? $order->trackingUrl() : null;
        $trackQr = $trackUrl ? app(\App\Services\QrCode::class)->svg($trackUrl, 150) : null;
    @endphp
    @if($trackUrl)
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title"><h2>Public Tracking</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                @if($trackQr)
                                    {!! $trackQr !!}
                                @else
                                    <span class="text-muted">Run "composer require bacon/bacon-qr-code" to show the QR code.</span>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <p class="text-muted">
                                    Share this code or link with the customer. They can see the order status without logging in.
                                    Prices and personal details are never shown.
                                </p>
                                <p style="font-size:24px; letter-spacing:3px; margin:6px 0;"><strong>{{ $order->trackingCodeFormatted() }}</strong></p>
                                <div class="input-group" style="margin-bottom:10px;">
                                    <input type="text" id="track-url" class="form-control" value="{{ $trackUrl }}" readonly>
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default" id="copy-track"><i class="fa fa-clipboard"></i> Copy link</button>
                                        <a href="{{ $trackUrl }}" target="_blank" class="btn btn-info"><i class="fa fa-external-link"></i> Open</a>
                                    </span>
                                </div>
                                <form action="{{ route('orders.tracking.regenerate', $order) }}" method="POST"
                                      onsubmit="return confirm('Create a new code? The old link will stop working.')">
                                    @csrf
                                    <button class="btn btn-xs btn-warning"><i class="fa fa-refresh"></i> Regenerate code</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if($order->allocations->count() > 0)
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title"><h2>Allocation History</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        <table class="table table-striped">
                            <thead><tr><th>Unit</th><th>Score</th><th>Status</th><th>Approved By</th></tr></thead>
                            <tbody>
                                @foreach($order->allocations as $alloc)
                                    <tr>
                                        <td>{{ $alloc->unit->name ?? '—' }}</td>
                                        <td>{{ $alloc->score }}</td>
                                        <td><span class="label label-info">{{ ucfirst($alloc->status) }}</span></td>
                                        <td>{{ $alloc->approvedBy?->name ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($order->jobs->count() > 0)
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title"><h2>Production Job</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        <table class="table table-striped">
                            <thead><tr><th>Job #</th><th>Unit</th><th>Qty</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                                @foreach($order->jobs as $job)
                                    <tr>
                                        <td>{{ $job->job_number }}</td>
                                        <td>{{ $job->unit->name ?? '—' }}</td>
                                        <td>{{ number_format($job->quantity) }}</td>
                                        <td><span class="label label-primary">{{ ucfirst($job->status) }}</span></td>
                                        <td><a href="{{ route('jobs.show', $job->id) }}" class="btn btn-xs btn-primary">Open</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
@push('scripts')
<script>
    var copyBtn = document.getElementById('copy-track');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var input = document.getElementById('track-url');
            input.select();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(input.value);
            } else {
                document.execCommand('copy');
            }
            copyBtn.innerHTML = '<i class="fa fa-check"></i> Copied';
        });
    }
</script>
@endpush