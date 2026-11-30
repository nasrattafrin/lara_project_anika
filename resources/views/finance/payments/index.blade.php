@extends('layouts.master')

@section('title', 'Payments')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Payments</h3></div></div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr><th>Date</th><th>Invoice</th><th>Order</th><th>Method</th><th>Reference</th><th class="text-right">Amount</th><th>Recorded by</th></tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td>{{ $p->paid_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('finance.invoices.show', $p->order_invoice_id) }}">
                                    {{ $p->invoice->invoice_number ?? '—' }}
                                </a>
                            </td>
                            <td>{{ $p->invoice->order->order_number ?? '—' }}</td>
                            <td>{{ $p->methodLabel() }}</td>
                            <td>{{ $p->reference ?: '—' }}</td>
                            <td class="text-right">৳{{ number_format($p->amount, 2) }}</td>
                            <td>{{ $p->recorder->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $payments->links() }}
        </div>
    </div>
@endsection