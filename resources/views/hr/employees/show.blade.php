@extends('layouts.master')

@section('title', $employee->name)

@section('content')
    @php $year = today()->year; @endphp

    <div class="page-title">
        <div class="title_left"><h3>{{ $employee->name }} <small>{{ $employee->employee_code }}</small></h3></div>
        <div class="title_right">
            <a href="{{ route('hr.employees.index') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Back</a>
            @if(auth()->user()->role === 'press_responsible')
                <a href="{{ route('hr.employees.edit', $employee->id) }}" class="btn btn-info pull-right"><i class="fa fa-pencil"></i> Edit</a>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Profile</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr><th>Designation</th><td>{{ $employee->designation }}</td></tr>
                        <tr><th>Unit</th><td>{{ $employee->unit->name ?? '—' }}</td></tr>
                        <tr><th>Phone</th><td>{{ $employee->phone ?: '—' }}</td></tr>
                        <tr><th>Login account</th><td>{{ $employee->user->email ?? '—' }}</td></tr>
                        <tr><th>Joined</th><td>{{ $employee->joining_date->format('d M Y') }}</td></tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="label label-{{ $employee->status === 'active' ? 'success' : 'default' }}">{{ ucfirst($employee->status) }}</span></td>
                        </tr>
                        @if($canSeeSalary)
                            <tr><th>Basic salary</th><td>৳{{ number_format($employee->basic_salary, 2) }}</td></tr>
                            <tr><th>Allowance</th><td>৳{{ number_format($employee->allowance, 2) }}</td></tr>
                            <tr><th>Overtime rate</th><td>৳{{ number_format($employee->overtime_rate, 2) }} / hour</td></tr>
                        @endif
                        <tr>
                            <th>Paid leave {{ $year }}</th>
                            <td>{{ $employee->paidLeaveRemaining($year) }} of {{ $employee->paid_leave_quota }} days left</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Attendance this month</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        @foreach($stats as $label => $value)
                            <tr><th>{{ $label }}</th><td>{{ $value }}</td></tr>
                        @endforeach
                    </table>
                </div>
            </div>

            <div class="x_panel">
                <div class="x_title"><h2>Recent leave requests</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-striped">
                        <thead><tr><th>Dates</th><th>Type</th><th>Days</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($leaves as $l)
                                <tr>
                                    <td>{{ $l->start_date->format('d M') }} - {{ $l->end_date->format('d M Y') }}</td>
                                    <td>{{ ucfirst($l->type) }}</td>
                                    <td>{{ $l->days }}</td>
                                    <td>
                                        {{ $l->statusLabel() }}
                                        @if($l->status === 'partially_approved')
                                            ({{ $l->approved_days }} of {{ $l->days }})
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center">No leave requests.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection