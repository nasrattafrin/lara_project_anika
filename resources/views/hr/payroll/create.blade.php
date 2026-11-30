@extends('layouts.master')

@section('title', 'New Payroll')

@section('content')
    <div class="page-title"><div class="title_left"><h3>New Payroll</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
                    @endif
                    <div class="alert alert-info">
                        A draft is created with one line for every active employee. Absence, unpaid leave and overtime come from the attendance sheet.
                    </div>
                    <form action="{{ route('hr.payroll.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Month <span class="text-danger">*</span></label>
                            <input type="month" name="period" class="form-control" max="{{ now()->format('Y-m') }}"
                                   value="{{ old('period', now()->format('Y-m')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Working days in the month <span class="text-danger">*</span></label>
                            <input type="number" name="working_days" class="form-control" min="1" max="31" value="{{ old('working_days', 26) }}" required>
                            <small class="text-muted">Used to find the salary of one day for deductions.</small>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                        </div>
                        <button class="btn btn-success"><i class="fa fa-calculator"></i> Create Draft</button>
                        <a href="{{ route('hr.payroll.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection