@extends('layouts.master')

@section('title', 'Attendance Summary')

@section('content')
    <div class="page-title">
        <div class="title_left"><h3>Attendance Summary: {{ $start->format('F Y') }}</h3></div>
        <div class="title_right">
            <a href="{{ route('hr.attendance.index') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Daily sheet</a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <form method="GET" action="{{ route('hr.attendance.summary') }}" class="form-inline" style="margin-bottom:15px;">
                <input type="month" name="month" class="form-control" value="{{ $month }}">
                @if(auth()->user()->role === 'press_responsible')
                    <select name="unit_id" class="form-control">
                        <option value="">All units</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}" @selected(request('unit_id') == $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </select>
                @endif
                <button class="btn btn-default">Show</button>
            </form>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Employee</th><th>Unit</th><th>Present</th><th>Absent</th><th>Half day</th>
                        <th>Paid leave</th><th>Unpaid leave</th><th>Overtime hours</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $e)
                        @php $r = $records->get($e->id, collect()); @endphp
                        <tr>
                            <td><a href="{{ route('hr.employees.show', $e->id) }}">{{ $e->name }}</a></td>
                            <td>{{ $e->unit->name ?? '—' }}</td>
                            <td>{{ $r->where('status', 'present')->count() }}</td>
                            <td>{{ $r->where('status', 'absent')->count() }}</td>
                            <td>{{ $r->where('status', 'half_day')->count() }}</td>
                            <td>{{ $r->where('status', 'paid_leave')->count() }}</td>
                            <td>{{ $r->where('status', 'unpaid_leave')->count() }}</td>
                            <td>{{ (float) $r->sum('overtime_hours') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No employees found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection