@extends('layouts.master')

@section('title', 'Attendance')

@section('content')
    <div class="page-title">
        <div class="title_left"><h3>Daily Attendance</h3></div>
        <div class="title_right">
            <a href="{{ route('hr.attendance.summary') }}" class="btn btn-info pull-right"><i class="fa fa-table"></i> Monthly summary</a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <form method="GET" action="{{ route('hr.attendance.index') }}" class="form-inline" style="margin-bottom:15px;">
                <input type="date" name="date" class="form-control" value="{{ $date->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}">
                @if(auth()->user()->role === 'press_responsible')
                    <select name="unit_id" class="form-control">
                        <option value="">All units</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}" @selected(request('unit_id') == $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </select>
                @endif
                <button class="btn btn-default">Load</button>
            </form>

            <form method="POST" action="{{ route('hr.attendance.store') }}">
                @csrf
                <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                <input type="hidden" name="unit_id" value="{{ request('unit_id') }}">

                <table class="table table-striped">
                    <thead>
                        <tr><th>Employee</th><th>Unit</th><th>Attendance</th><th style="width:140px;">Overtime (hours)</th></tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $e)
                            @php
                                $rec = $records->get($e->id);
                                $onLeave = $rec && in_array($rec->status, ['paid_leave', 'unpaid_leave']);
                                $current = $rec->status ?? 'present';
                            @endphp
                            <tr>
                                <td><strong>{{ $e->name }}</strong><br><small class="text-muted">{{ $e->employee_code }}</small></td>
                                <td>{{ $e->unit->name ?? '—' }}</td>
                                <td>
                                    @if($onLeave)
                                        <span class="label label-info">On approved leave ({{ \App\Models\AttendanceRecord::STATUSES[$rec->status] }})</span>
                                    @else
                                        @foreach(['present' => 'Present', 'absent' => 'Absent', 'half_day' => 'Half day'] as $key => $label)
                                            <label style="margin-right:12px; font-weight:normal;">
                                                <input type="radio" name="rows[{{ $e->id }}][status]" value="{{ $key }}" @checked($current === $key)>
                                                {{ $label }}
                                            </label>
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @unless($onLeave)
                                        <input type="number" step="0.25" min="0" max="16" name="rows[{{ $e->id }}][overtime]"
                                               class="form-control" value="{{ $rec->overtime_hours ?? 0 }}">
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No active employees found.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                @if($employees->count() > 0)
                    <button class="btn btn-success"><i class="fa fa-save"></i> Save Attendance</button>
                    <span class="text-muted" style="margin-left:10px;">Days you do not mark are treated as present in payroll.</span>
                @endif
            </form>
        </div>
    </div>
@endsection