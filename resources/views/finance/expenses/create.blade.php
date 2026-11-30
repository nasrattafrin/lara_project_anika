@extends('layouts.master')

@section('title', 'Add Expense')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Add Expense</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
                    @endif
                    <form action="{{ route('finance.expenses.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-control" required>
                                @foreach(\App\Models\Expense::CATEGORIES as $key => $label)
                                    @continue($key === 'payroll')
                                    <option value="{{ $key }}" @selected(old('category') == $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Payroll expenses are posted automatically when a payroll is paid.</small>
                        </div>
                        <div class="form-group">
                            <label>Unit</label>
                            <select name="unit_id" class="form-control">
                                <option value="">Whole press</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}" @selected(old('unit_id') == $u->id)>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount (৳) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Date <span class="text-danger">*</span></label>
                            <input type="date" name="expense_date" class="form-control" max="{{ today()->format('Y-m-d') }}"
                                   value="{{ old('expense_date', today()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Description <span class="text-danger">*</span></label>
                            <input type="text" name="description" class="form-control" value="{{ old('description') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Reference (bill / voucher no.)</label>
                            <input type="text" name="reference" class="form-control" value="{{ old('reference') }}">
                        </div>
                        <button class="btn btn-success"><i class="fa fa-save"></i> Save</button>
                        <a href="{{ route('finance.expenses.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection