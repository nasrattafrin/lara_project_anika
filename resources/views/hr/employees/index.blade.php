@extends('layouts.master')

@section('title', 'Employees')

@section('content')
    <div class="page-title">
        <div class="title_left"><h3>Employees</h3></div>
        <div class="title_right">
            @if(auth()->user()->role === 'press_responsible')
                <a href="{{ route('hr.employees.create') }}" class="btn btn-primary pull-right">
                    <i class="fa fa-plus"></i> Add Employee
                </a>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Code</th><th>Name</th><th>Designation</th><th>Unit</th><th>Phone</th>
                        @if($canSeeSalary)<th class="text-right">Basic salary</th>@endif
                        <th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $e)
                        <tr>
                            <td>{{ $e->employee_code }}</td>
                            <td><strong>{{ $e->name }}</strong></td>
                            <td>{{ $e->designation }}</td>
                            <td>{{ $e->unit->name ?? '—' }}</td>
                            <td>{{ $e->phone ?: '—' }}</td>
                            @if($canSeeSalary)<td class="text-right">৳{{ number_format($e->basic_salary, 2) }}</td>@endif
                            <td><span class="label label-{{ $e->status === 'active' ? 'success' : 'default' }}">{{ ucfirst($e->status) }}</span></td>
                            <td>
                                <a href="{{ route('hr.employees.show', $e->id) }}" class="btn btn-xs btn-primary">Open</a>
                                @if(auth()->user()->role === 'press_responsible')
                                    <a href="{{ route('hr.employees.edit', $e->id) }}" class="btn btn-xs btn-info">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No employees found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection