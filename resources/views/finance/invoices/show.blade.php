@extends('layouts.master')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
    @php
        $colors = ['issued' => 'info', 'partially_paid' => 'warning', 'paid' => 'success', 'cancelled' => 'default'];
        $labels = ['issued' => 'Unpaid', 'partially_paid' => 'Partially paid', 'paid' => 'Paid', 'cancelled' => 'Void'];
        $isAccountant = auth()->user()->role === 'accountant';
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Invoice {{ $invoice->invoice_number }}</h3></div>
        <div class="title_right">
            <a href="{{ route('finance.invoices.index') }}" class="btn btn-default pull-right">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <a href="{{ route('finance.invoices.print', $invoice) }}" target="_blank" class="btn btn-info pull-right">
                <i class="fa fa-print"></i> Print
            </a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Summary</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr><th>Status</th><td><span class="label label-{{ $colors[$invoice->status] ?? 'default' }}">{{ $labels[$invoice->status] ?? $invoice->status }}</span></td></tr>
                        <tr><th>Customer</th><td>{{ $invoice->customer->name ?? 'Walk-in' }}</td></tr>
                        <tr><th>Order</th><td><a href="{{ route('orders.show', $invoice->order_id) }}">{{ $invoice->order->order_number ?? '—' }}</a></td></tr>
                        <tr><th>Issue date</th><td>{{ $invoice->issue_date->format('d M Y') }}</td></tr>
                        <tr>
                            <th>Due date</th>
                            <td>
                                {{ $invoice->due_date->format('d M Y') }}
                                @if($invoice->isOverdue())
                                    <span class="label label-danger">{{ $invoice->daysOverdue() }} days overdue</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Subtotal (excl. tax)</th><td>৳{{ number_format($invoice->subtotal, 2) }}</td></tr>
                        <tr><th>Tax</th><td>৳{{ number_format($invoice->tax_amount, 2) }}</td></tr>
                        <tr><th>Discount</th><td>৳{{ number_format($invoice->discount, 2) }}</td></tr>
                        <tr><th>Total</th><td><strong>৳{{ number_format($invoice->total, 2) }}</strong></td></tr>
                        <tr><th>Paid</th><td>৳{{ number_format($invoice->paid_amount, 2) }}</td></tr>
                        <tr class="warning"><th>Balance due</th><td><strong>৳{{ number_format($invoice->balance(), 2) }}</strong></td></tr>
                        @if($invoice->status === 'cancelled')
                            <tr><th>Void reason</th><td>{{ $invoice->void_reason }}</td></tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            @if($isAccountant && $invoice->isOpen())
                <div class="x_panel">
                    <div class="x_title"><h2>Record Payment</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        @if ($errors->any())
                            <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                        @endif
                        <form action="{{ route('finance.payments.store', $invoice) }}" method="POST" id="payment-form">
                            @csrf
                            <input type="hidden" name="idempotency_key" value="{{ \Illuminate\Support\Str::uuid() }}">
                            <div class="form-group">
                                <label>Amount (৳) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" max="{{ $invoice->balance() }}" name="amount"
                                       class="form-control" value="{{ old('amount', $invoice->balance()) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Method <span class="text-danger">*</span></label>
                                <select name="method" class="form-control" required>
                                    @foreach(\App\Models\OrderPayment::METHODS as $key => $label)
                                        <option value="{{ $key }}" @selected(old('method') == $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Reference (required unless cash)</label>
                                <input type="text" name="reference" class="form-control" value="{{ old('reference') }}"
                                       placeholder="Transaction ID, cheque number">
                            </div>
                            <div class="form-group">
                                <label>Payment date <span class="text-danger">*</span></label>
                                <input type="date" name="paid_at" class="form-control" max="{{ today()->format('Y-m-d') }}"
                                       value="{{ old('paid_at', today()->format('Y-m-d')) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Notes</label>
                                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                            </div>
                            <button class="btn btn-success" id="payment-submit"><i class="fa fa-money"></i> Save Payment</button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="x_panel">
                <div class="x_title"><h2>Payments</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-striped">
                        <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th class="text-right">Amount</th><th>By</th></tr></thead>
                        <tbody>
                            @forelse($invoice->payments as $p)
                                <tr>
                                    <td>{{ $p->paid_at->format('d M Y') }}</td>
                                    <td>{{ $p->methodLabel() }}</td>
                                    <td>{{ $p->reference ?: '—' }}</td>
                                    <td class="text-right">৳{{ number_format($p->amount, 2) }}</td>
                                    <td>{{ $p->recorder->name ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No payments yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($isAccountant && $invoice->status !== 'cancelled' && (float) $invoice->paid_amount == 0)
                <div class="x_panel">
                    <div class="x_title"><h2>Void Invoice</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        <form action="{{ route('finance.invoices.void', $invoice) }}" method="POST"
                              onsubmit="return confirm('Void this invoice?')">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="void_reason" class="form-control" placeholder="Reason" required>
                                <span class="input-group-btn">
                                    <button class="btn btn-danger"><i class="fa fa-ban"></i> Void</button>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Stop double clicks: the button is disabled after the first submit
    var paymentForm = document.getElementById('payment-form');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function () {
            var btn = document.getElementById('payment-submit');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving...';
        });
    }
</script>
@endpush