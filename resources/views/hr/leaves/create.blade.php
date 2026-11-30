@extends('layouts.master')

@section('title', 'New Leave Request')

@section('content')
    <div class="page-title"><div class="title_left"><h3>New Leave Request</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-7">
            <div class="x_panel">
                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
                    @endif
                    <form action="{{ route('hr.leaves.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-control" required>
                                @foreach($employees as $e)
                                    <option value="{{ $e->id }}" @selected(old('employee_id') == $e->id)>
                                        {{ $e->name }} ({{ $e->employee_code }}), paid leave left: {{ $e->paidLeaveRemaining(today()->year) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="paid" @selected(old('type') === 'paid')>Paid leave</option>
                                <option value="unpaid" @selected(old('type') === 'unpaid')>Unpaid leave (salary is deducted)</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>From <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>To <span class="text-danger">*</span></label>
                                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Reason <span class="text-danger">*</span></label>
                            <input type="text" name="reason" class="form-control" value="{{ old('reason') }}" required>
                        </div>
                        <button class="btn btn-success"><i class="fa fa-paper-plane"></i> Send for approval</button>
                        <a href="{{ route('hr.leaves.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection