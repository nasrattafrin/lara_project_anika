@extends('layouts.master')

@section('title', 'Leave Requests')

@section('content')
    @php $colors = ['pending' => 'info', 'approved' => 'success', 'rejected' => 'danger']; @endphp

    <div class="page-title">
        <div class="title_left"><h3>Leave Requests</h3></div>
        <div class="title_right">
            <a href="{{ route('hr.leaves.create') }}" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> New Request</a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>Requests</h2>
            <div class="pull-right">
                <a href="{{ route('hr.leaves.index') }}" class="btn btn-xs btn-default">All</a>
                @foreach(['pending', 'approved', 'rejected'] as $s)
                    <a href="{{ route('hr.leaves.index', ['status' => $s]) }}" class="btn btn-xs btn-{{ $colors[$s] }}">{{ ucfirst($s) }}</a>
                @endforeach
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr><th>Employee</th><th>Unit</th><th>Type</th><th>Dates</th><th>Days</th><th>Reason</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($leaves as $l)
                        <tr>
                            <td>{{ $l->employee->name ?? '—' }}</td>
                            <td>{{ $l->employee->unit->name ?? '—' }}</td>
                            <td>{{ ucfirst($l->type) }}</td>
                            <td>{{ $l->start_date->format('d M') }} - {{ $l->end_date->format('d M Y') }}</td>
                            <td>{{ $l->days }}</td>
                            <td>{{ $l->reason }}@if($l->decision_note)<br><small class="text-muted">Decision: {{ $l->decision_note }}</small>@endif</td>
                            <td><span class="label label-{{ $colors[$l->status] ?? 'default' }}">{{ ucfirst($l->status) }}</span></td>
                            <td style="min-width:260px;">
                                @if($l->status === 'pending' && auth()->user()->role === 'press_responsible')
                                    <form action="{{ route('hr.leaves.approve', $l->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button class="btn btn-xs btn-success"><i class="fa fa-check"></i> Approve</button>
                                    </form>
                                    <form action="{{ route('hr.leaves.reject', $l->id) }}" method="POST" style="display:inline-flex; gap:4px;">
                                        @csrf
                                        <input type="text" name="decision_note" class="form-control input-sm" placeholder="Reject reason" required style="width:120px;">
                                        <button class="btn btn-xs btn-danger">Reject</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No leave requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $leaves->links() }}
        </div>
    </div>
@endsection