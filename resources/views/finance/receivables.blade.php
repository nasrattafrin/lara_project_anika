@extends('layouts.master')

@section('title', 'Receivables')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Receivables and Aging</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        @foreach($bands as $band => $amount)
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="x_panel text-center" style="margin-bottom:10px;">
                    <div class="x_content">
                        <div class="text-muted" style="font-size:12px;">{{ $band }}</div>
                        <div style="font-size:20px; font-weight:bold;" class="{{ $loop->first ? '' : ($amount > 0 ? 'text-danger' : '') }}">
                            ৳{{ number_format($amount, 0) }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-md-2 col-sm-4 col-xs-6">
            <div class="x_panel text-center" style="margin-bottom:10px; background:#f1f3f5;">
                <div class="x_content">
                    <div class="text-muted" style="font-size:12px;">Total unpaid</div>
                    <div style="font-size:20px; font-weight:bold;">৳{{ number_format(array_sum($bands), 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_title"><h2>Unpaid invoices</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-striped">
                        <thead>
                            <tr><th>Invoice</th><th>Customer</th><th>Due</th><th>Age</th><th class="text-right">Balance</th></tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $inv)
                                <tr>
                                    <td><a href="{{ route('finance.invoices.show', $inv) }}">{{ $inv->invoice_number }}</a></td>
                                    <td>{{ $inv->customer->name ?? 'Walk-in' }}</td>
                                    <td>{{ $inv->due_date->format('d M Y') }}</td>
                                    <td>
                                        <span class="label label-{{ $inv->isOverdue() ? 'danger' : 'default' }}">{{ $inv->agingBand() }}</span>
                                    </td>
                                    <td class="text-right">৳{{ number_format($inv->balance(), 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No unpaid invoices.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="x_panel">
                <div class="x_title"><h2>Unpaid by customer</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table">
                        @forelse($byCustomer as $name => $amount)
                            <tr><td>{{ $name }}</td><td class="text-right">৳{{ number_format($amount, 2) }}</td></tr>
                        @empty
                            <tr><td class="text-muted">Nothing outstanding.</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection