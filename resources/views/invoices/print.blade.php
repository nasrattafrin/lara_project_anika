<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page { size: A4; margin: 14mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #222; margin: 0; background: #eee; font-size: 14px; }
        .toolbar { max-width: 820px; margin: 16px auto 0; text-align: right; }
        .toolbar a, .toolbar button {
            display: inline-block; padding: 8px 16px; border: 0; border-radius: 4px; cursor: pointer;
            background: #2a3f54; color: #fff; text-decoration: none; font-size: 14px; margin-left: 6px;
        }
        .toolbar a.light { background: #999; }
        .sheet { max-width: 820px; margin: 12px auto 30px; background: #fff; padding: 40px; position: relative; overflow: hidden; }
        .head { display: flex; justify-content: space-between; border-bottom: 3px solid #2a3f54; padding-bottom: 16px; }
        .head h1 { margin: 0; font-size: 28px; color: #2a3f54; letter-spacing: 2px; }
        .muted { color: #777; font-size: 12px; }
        .meta { display: flex; justify-content: space-between; margin: 24px 0; gap: 20px; }
        .meta div { flex: 1; }
        .meta h4 { margin: 0 0 6px; font-size: 12px; text-transform: uppercase; color: #777; letter-spacing: 1px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f3f5; text-align: left; padding: 9px 10px; font-size: 12px; text-transform: uppercase; }
        td { padding: 9px 10px; border-bottom: 1px solid #e6e6e6; }
        .r { text-align: right; }
        .totals { width: 340px; margin: 18px 0 0 auto; }
        .totals td { border: 0; padding: 5px 10px; }
        .totals .grand td { border-top: 2px solid #2a3f54; font-weight: bold; font-size: 16px; }
        .totals .due td { background: #f1f3f5; font-weight: bold; font-size: 16px; }
        h3 { margin: 28px 0 8px; font-size: 14px; }
        .stamp {
            position: absolute; top: 150px; right: 60px; transform: rotate(-14deg);
            border: 4px solid; padding: 4px 18px; font-size: 34px; font-weight: bold; letter-spacing: 4px; opacity: .25;
        }
        .stamp.paid { color: #1a9e55; border-color: #1a9e55; }
        .stamp.void { color: #c0392b; border-color: #c0392b; }
        .foot { margin-top: 40px; text-align: center; color: #777; font-size: 12px; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { margin: 0; padding: 0; max-width: none; }
        }
    </style>
</head>
<body>
    @php
        $tenant = $invoice->tenant;
        $customer = $invoice->customer;
        $statusLabels = ['issued' => 'Unpaid', 'partially_paid' => 'Partially paid', 'paid' => 'Paid', 'cancelled' => 'Void'];
    @endphp

    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="light">Back</a>
        <button onclick="window.print()">Print / Save as PDF</button>
    </div>

    <div class="sheet">
        @if($invoice->status === 'paid')
            <div class="stamp paid">PAID</div>
        @elseif($invoice->status === 'cancelled')
            <div class="stamp void">VOID</div>
        @endif

        <div class="head">
            <div>
                <h2 style="margin:0;">{{ $tenant->name ?? 'Printing Press' }}</h2>
                <div class="muted">
                    {{ $tenant->email ?? '' }}
                    @if(!empty($tenant->phone)) &middot; {{ $tenant->phone }} @endif
                </div>
            </div>
            <div style="text-align:right;">
                <h1>INVOICE</h1>
                <div><strong>{{ $invoice->invoice_number }}</strong></div>
                <div class="muted">{{ $statusLabels[$invoice->status] ?? ucfirst($invoice->status) }}</div>
            </div>
        </div>

        <div class="meta">
            <div>
                <h4>Bill to</h4>
                @if($customer)
                    <strong>{{ $customer->name }}</strong><br>
                    @if($customer->company_name){{ $customer->company_name }}<br>@endif
                    {{ $customer->email }}<br>
                    @if($customer->phone){{ $customer->phone }}@endif
                @else
                    <strong>Walk-in customer</strong>
                @endif
            </div>
            <div>
                <h4>Invoice details</h4>
                Issue date: {{ $invoice->issue_date->format('d M Y') }}<br>
                Due date: {{ $invoice->due_date->format('d M Y') }}<br>
                Order: {{ $invoice->order->order_number ?? '—' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="r">Qty</th>
                    <th class="r">Unit price</th>
                    <th class="r">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->lines as $line)
                    <tr>
                        <td>{{ $line['product_name'] }}</td>
                        <td class="r">{{ number_format($line['quantity']) }}</td>
                        <td class="r">৳{{ number_format($line['unit_price'], 2) }}</td>
                        <td class="r">৳{{ number_format($line['total_price'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="muted" style="margin-top:6px;">Item prices include tax.</div>

        <table class="totals">
            <tr><td>Subtotal (excl. tax)</td><td class="r">৳{{ number_format($invoice->subtotal, 2) }}</td></tr>
            <tr><td>Tax</td><td class="r">৳{{ number_format($invoice->tax_amount, 2) }}</td></tr>
            @if((float) $invoice->discount > 0)
                <tr><td>Discount</td><td class="r">-৳{{ number_format($invoice->discount, 2) }}</td></tr>
            @endif
            <tr class="grand"><td>Total</td><td class="r">৳{{ number_format($invoice->total, 2) }}</td></tr>
            <tr><td>Paid</td><td class="r">৳{{ number_format($invoice->paid_amount, 2) }}</td></tr>
            <tr class="due"><td>Balance due</td><td class="r">৳{{ number_format($invoice->balance(), 2) }}</td></tr>
        </table>

        @if($invoice->payments->count() > 0)
            <h3>Payments received</h3>
            <table>
                <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th class="r">Amount</th></tr></thead>
                <tbody>
                    @foreach($invoice->payments as $p)
                        <tr>
                            <td>{{ $p->paid_at->format('d M Y') }}</td>
                            <td>{{ $p->methodLabel() }}</td>
                            <td>{{ $p->reference ?: '—' }}</td>
                            <td class="r">৳{{ number_format($p->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if($invoice->notes)
            <h3>Notes</h3>
            <div>{{ $invoice->notes }}</div>
        @endif
                @php
            $trackOrder = $invoice->order;
            $trackUrl = ($trackOrder && $trackOrder->tracking_code) ? $trackOrder->trackingUrl() : null;
            $trackQr = $trackUrl ? app(\App\Services\QrCode::class)->svg($trackUrl, 100) : null;
        @endphp
        @if($trackUrl)
            <div style="display:flex; align-items:center; gap:14px; margin-top:26px; padding-top:14px; border-top:1px solid #e6e6e6;">
                @if($trackQr)<div>{!! $trackQr !!}</div>@endif
                <div class="muted">
                    <strong style="color:#222;">Track your order</strong><br>
                    Scan the code or open {{ url('/track') }}<br>
                    Tracking code: <strong style="color:#222;">{{ $trackOrder->trackingCodeFormatted() }}</strong>
                </div>
            </div>
        @endif

        <div class="foot">Thank you for your business.</div>
    </div>
</body>
</html>