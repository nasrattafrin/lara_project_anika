@php $e = $employee ?? null; @endphp

@if ($errors->any())
    <div class="alert alert-danger"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Employee code <span class="text-danger">*</span></label>
            <input type="text" name="employee_code" class="form-control" value="{{ old('employee_code', $e?->employee_code ?? ($nextCode ?? '')) }}" required>
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-group">
            <label>Full name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $e?->name) }}" required>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Designation <span class="text-danger">*</span></label>
            <input type="text" name="designation" class="form-control" value="{{ old('designation', $e?->designation) }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $e?->phone) }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Unit</label>
            <select name="unit_id" class="form-control">
                <option value="">No unit</option>
                @foreach($units as $u)
                    <option value="{{ $u->id }}" @selected(old('unit_id', $e?->unit_id) == $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Login account (optional)</label>
            <select name="user_id" class="form-control">
                <option value="">No login</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected(old('user_id', $e?->user_id) == $u->id)>{{ $u->name }} ({{ str_replace('_', ' ', $u->role) }})</option>
                @endforeach
            </select>
            <small class="text-muted">A manager or operator login follows the unit of the employee.</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Joining date <span class="text-danger">*</span></label>
            <input type="date" name="joining_date" class="form-control"
                   value="{{ old('joining_date', $e?->joining_date?->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}" required>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>Basic salary (৳) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" name="basic_salary" class="form-control" value="{{ old('basic_salary', $e?->basic_salary ?? 0) }}" required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Monthly allowance (৳) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" name="allowance" class="form-control" value="{{ old('allowance', $e?->allowance ?? 0) }}" required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Overtime rate per hour (৳) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" name="overtime_rate" class="form-control" value="{{ old('overtime_rate', $e?->overtime_rate ?? 0) }}" required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Paid leave per year (days) <span class="text-danger">*</span></label>
            <input type="number" min="0" max="60" name="paid_leave_quota" class="form-control" value="{{ old('paid_leave_quota', $e?->paid_leave_quota ?? 14) }}" required>
        </div>
    </div>
</div>

<div class="form-group">
    <label>Status <span class="text-danger">*</span></label>
    <select name="status" class="form-control" required>
        @foreach(['active', 'inactive'] as $s)
            <option value="{{ $s }}" @selected(old('status', $e?->status ?? 'active') == $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <small class="text-muted">Inactive employees are left out of new payroll runs.</small>
</div>