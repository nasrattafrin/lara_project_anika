@php $r = $rule ?? null; @endphp

@if ($errors->any())
    <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="form-group">
    <label>Printing type <span class="text-danger">*</span></label>
    <select name="process_type" class="form-control" required>
        @foreach(\App\Models\Machine::TYPES as $key => $label)
            <option value="{{ $key }}" @selected(old('process_type', $r?->process_type) == $key)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Material cost per piece (৳) <span class="text-danger">*</span></label>
            <input type="number" step="0.0001" min="0" name="material_cost" class="form-control"
                   value="{{ old('material_cost', $r?->material_cost ?? 0.3) }}" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Printing cost per piece (৳) <span class="text-danger">*</span></label>
            <input type="number" step="0.0001" min="0" name="printing_cost" class="form-control"
                   value="{{ old('printing_cost', $r?->printing_cost ?? 0.5) }}" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Finishing cost per piece (৳) <span class="text-danger">*</span></label>
            <input type="number" step="0.0001" min="0" name="finishing_cost" class="form-control"
                   value="{{ old('finishing_cost', $r?->finishing_cost ?? 0.1) }}" required>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Profit margin (%) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" max="500" name="profit_percent" class="form-control"
                   value="{{ old('profit_percent', $r?->profit_percent ?? 20) }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Tax (%) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" max="100" name="tax_percent" class="form-control"
                   value="{{ old('tax_percent', $r?->tax_percent ?? 5) }}" required>
        </div>
    </div>
</div>

<div class="checkbox">
    <label>
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $r?->is_active ?? true))>
        Active
    </label>
</div>