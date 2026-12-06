@extends('layouts.print')

@section('title', 'Job card ' . $job->job_number)

@section('content')
    @php
        $order = $job->order;
        $scanUrl = route('jobs.scan', $job->job_number);
        $qr = app(\App\Services\QrCode::class)->svg($scanUrl, 150);
        $artwork = $order->files->first();
        $stages = ['queued' => 'Queued', 'printing' => 'Printing', 'qc' => 'Quality check', 'ready' => 'Ready', 'delivered' => 'Delivered'];
    @endphp

    <div class="head">
        <div>
            <h2 style="margin:0;">{{ $job->unit->tenant->name ?? 'Printing Press' }}</h2>
            <div class="muted">Production job card</div>
        </div>
        <div style="text-align:right;">
            <h1>{{ $job->job_number }}</h1>
            <div class="muted">Printed {{ now()->format('d M Y H:i') }}</div>
        </div>
    </div>

    <div style="display:flex; gap:20px; align-items:flex-start;">
        <div style="flex:1;">
            <table>
                <tr><td style="width:150px;"><strong>Order</strong></td><td>{{ $order->order_number ?? '—' }}</td></tr>
                <tr><td><strong>Unit</strong></td><td>{{ $job->unit->name ?? '—' }}</td></tr>
                <tr><td><strong>Quantity</strong></td><td style="font-size:16px;"><strong>{{ number_format($job->quantity) }}</strong> pcs</td></tr>
                <tr><td><strong>Deadline</strong></td><td style="font-size:16px;"><strong>{{ $job->deadline?->format('d M Y') ?? '—' }}</strong></td></tr>
                <tr><td><strong>Current stage</strong></td><td>{{ $stages[$job->status] ?? ucfirst($job->status) }}</td></tr>
                <tr><td><strong>Rework count</strong></td><td>{{ $job->rework_count }}</td></tr>
                <tr>
                    <td><strong>Artwork</strong></td>
                    <td>{{ $artwork ? 'Version ' . $artwork->version . ': ' . $artwork->original_name : 'No file uploaded' }}</td>
                </tr>
            </table>
        </div>
        <div style="width:170px; text-align:center;">
            @if($qr)
                {!! $qr !!}
            @else
                <div class="muted">QR code not available.<br>Run: composer require bacon/bacon-qr-code</div>
            @endif
            <div class="muted" style="margin-top:6px;">Scan to update the stage</div>
        </div>
    </div>

    <h3 style="margin:18px 0 6px;">Items</h3>
    <table>
        <thead>
            <tr><th>Product</th><th>Printing type</th><th class="r">Qty</th><th>Size</th><th>Paper</th><th>Finishing</th></tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ \App\Models\Machine::TYPES[$item->process_type] ?? '—' }}</td>
                    <td class="r">{{ number_format($item->quantity) }}</td>
                    <td>{{ $item->size ?: '—' }}</td>
                    <td>{{ $item->paper_type ?: '—' }}</td>
                    <td>{{ $item->finishing ?: '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($order->notes)
        <h3 style="margin:14px 0 6px;">Order notes</h3>
        <div>{{ $order->notes }}</div>
    @endif

    <h3 style="margin:18px 0 6px;">Stage sign-off</h3>
    <table>
        <thead><tr><th>Stage</th><th>Date and time</th><th>Done by</th><th>Remarks</th></tr></thead>
        <tbody>
            @foreach($stages as $key => $label)
                <tr style="height:34px;">
                    <td>{{ $label }} @if($key === $job->status)<span class="muted">(current)</span>@endif</td>
                    <td></td><td></td><td></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="muted">
        If a job fails quality check, use "Send for Rework" on the scan page and write the reason there.
        Scanning needs a login. Operators only see jobs of their own unit.
    </div>

    <div class="sign">
        <div>Operator</div>
        <div>Unit manager</div>
        <div>Quality check</div>
    </div>
@endsection