@extends('layouts.master')

@section('title', 'Transfers')

@section('content')
    @php
        $colors = [
            'requested' => 'info', 'approved' => 'primary', 'handed_over' => 'warning',
            'completed' => 'success', 'rejected' => 'danger', 'cancelled' => 'default',
        ];
    @endphp

    <div class="page-title"><div class="title_left"><h3>Job Transfers</h3></div></div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>All Transfers</h2>
            <div class="pull-right">
                <a href="{{ route('transfers.index') }}" class="btn btn-xs btn-default">All</a>
                @foreach(['requested', 'approved', 'handed_over', 'completed', 'rejected'] as $s)
                    <a href="{{ route('transfers.index', ['status' => $s]) }}" class="btn btn-xs btn-{{ $colors[$s] }}">
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </a>
                @endforeach
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr><th>#</th><th>Job</th><th>From</th><th>To</th><th>Qty</th><th>Status</th><th>Requested</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($transfers as $t)
                        <tr>
                            <td>{{ $t->id }}</td>
                            <td>{{ $t->job->job_number ?? '—' }}</td>
                            <td>{{ $t->fromUnit->name ?? '—' }}</td>
                            <td>{{ $t->toUnit->name ?? '—' }}</td>
                            <td>{{ number_format($t->remaining_quantity) }}</td>
                            <td><span class="label label-{{ $colors[$t->status] ?? 'default' }}">{{ ucfirst(str_replace('_', ' ', $t->status)) }}</span></td>
                            <td>{{ $t->created_at->format('d M H:i') }}</td>
                            <td><a href="{{ route('transfers.show', $t->id) }}" class="btn btn-xs btn-primary">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No transfers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $transfers->links() }}
        </div>
    </div>
@endsection