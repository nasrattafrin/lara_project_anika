@php $i = $item ?? null; @endphp

@if ($errors->any())
    <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>SKU <span class="text-danger">*</span></label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku', $i?->sku) }}" required>
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-group">
            <label>Item name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $i?->name) }}" required>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Category <span class="text-danger">*</span></label>
            <select name="category" class="form-control" required>
                @foreach(\App\Models\InventoryItem::CATEGORIES as $key => $label)
                    <option value="{{ $key }}" @selected(old('category', $i?->category) == $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Measure unit <span class="text-danger">*</span></label>
            <input type="text" name="measure_unit" class="form-control" placeholder="sheet, ream, kg, liter, piece"
                   value="{{ old('measure_unit', $i?->measure_unit) }}" required>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Reorder level <span class="text-danger">*</span></label>
            <input type="number" step="0.001" min="0" name="reorder_level" class="form-control"
                   value="{{ old('reorder_level', $i?->reorder_level ?? 0) }}" required>
            <small class="text-muted">An alert shows when stock is at or below this number. Use 0 for no alert.</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Cost per unit (৳) <span class="text-danger">*</span></label>
            <input type="number" step="0.0001" min="0" name="cost_per_unit" class="form-control"
                   value="{{ old('cost_per_unit', $i?->cost_per_unit ?? 0) }}" required>
        </div>
    </div>
</div>

<div class="checkbox">
    <label>
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $i?->is_active ?? true))> Active
    </label>
</div>