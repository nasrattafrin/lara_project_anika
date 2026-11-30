@extends('layouts.master')

@section('title', $item->name)

@section('content')
    @php
        $isManager = auth()->user()->role === 'unit_manager';
        $types = $isManager
            ? ['issue' => \App\Models\StockMovement::TYPES['issue'], 'scrap' => \App\Models\StockMovement::TYPES['scrap']]
            : \App\Models\StockMovement::TYPES;
        $typeColors = ['receipt' => 'success', 'issue' => 'primary', 'scrap' => 'danger', 'adjustment' => 'warning'];
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3), '0'), '.');
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>{{ $item->name }} <small>{{ $item->sku }}</small></h3></div>
        <div class="title_right">
            <a href="{{ route('inventory.index') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-5">
            <div class="x_panel">
                <div class="x_title"><h2>Stock</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <div style="font-size:30px; font-weight:bold;" class="{{ $item->isLow() ? 'text-danger' : '' }}">
                        {{ $fmt($item->quantity) }} <small>{{ $item->measure_unit }}</small>
                    </div>
                    @if($item->isLow())
                        <div class="alert alert-danger" style="margin-top:10px;">
                            Stock is at or below the reorder level ({{ $fmt($item->reorder_level) }}). Time to buy more.
                        </div>
                    @endif
                    <table class="table table-bordered" style="margin-top:10px;">
                        <tr><th>Category</th><td>{{ $item->categoryLabel() }}</td></tr>
                        <tr><th>Reorder level</th><td>{{ $fmt($item->reorder_level) }}</td></tr>
                        <tr><th>Cost per unit</th><td>৳{{ number_format($item->cost_per_unit, 4) }}</td></tr>
                        <tr><th>Stock value</th><td>৳{{ number_format((float) $item->quantity * (float) $item->cost_per_unit, 2) }}</td></tr>
                    </table>
                </div>
            </div>

            @if($item->is_active)
                <div class="x_panel">
                    <div class="x_title"><h2>Post Stock Movement</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        @if ($errors->any())
                            <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                        @endif
                        <form action="{{ route('inventory.movements.store', $item->id) }}" method="POST" id="movement-form">
                            @csrf
                            <div class="form-group">
                                <label>Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-control" required>
                                    @foreach($types as $key => $label)
                                        <option value="{{ $key }}" @selected(old('type') == $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Quantity ({{ $item->measure_unit }}) <span class="text-danger">*</span></label>
                                <input type="number" step="0.001" name="quantity" class="form-control" value="{{ old('quantity') }}" required>
                                <small class="text-muted">For an adjustment, use a negative number to reduce stock.</small>
                            </div>
                            @unless($isManager)
                                <div class="form-group">
                                    <label>Unit (optional)</label>
                                    <select name="unit_id" class="form-control">
                                        <option value="">None</option>
                                        @foreach($units as $u)
                                            <option value="{{ $u->id }}" @selected(old('unit_id') == $u->id)>{{ $u->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endunless
                            <div class="form-group">
                                <label>Production job (optional)</label>
                                <select name="production_job_id" class="form-control">
                                    <option value="">None</option>
                                    @foreach($jobs as $j)
                                        <option value="{{ $j->id }}" @selected(old('production_job_id') == $j->id)>{{ $j->job_number }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Reference <span class="text-danger">*</span></label>
                                <input type="text" name="reference" class="form-control" value="{{ old('reference') }}"
                                       placeholder="PO number, job number or reason" required>
                            </div>
                            <div class="form-group">
                                <label>Notes</label>
                                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                            </div>
                            <button class="btn btn-success" id="movement-submit"><i class="fa fa-check"></i> Post</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-7">
            <div class="x_panel">
                <div class="x_title"><h2>Movement ledger</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-striped">
                        <thead>
                            <tr><th>Date</th><th>Type</th><th class="text-right">Change</th><th class="text-right">Balance</th><th>Reference</th><th>By</th></tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $m)
                                <tr>
                                    <td>{{ $m->created_at->format('d M H:i') }}</td>
                                    <td><span class="label label-{{ $typeColors[$m->type] ?? 'default' }}">{{ ucfirst($m->type) }}</span></td>
                                    <td class="text-right {{ (float) $m->qty_delta < 0 ? 'text-danger' : 'text-success' }}">
                                        {{ (float) $m->qty_delta > 0 ? '+' : '' }}{{ $fmt($m->qty_delta) }}
                                    </td>
                                    <td class="text-right">{{ $fmt($m->balance_after) }}</td>
                                    <td>
                                        {{ $m->reference }}
                                        @if($m->unit)<br><small class="text-muted">{{ $m->unit->name }}</small>@endif
                                        @if($m->job)<br><small class="text-muted">{{ $m->job->job_number }}</small>@endif
                                    </td>
                                    <td>{{ $m->creator->name ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">No movements yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $movements->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    var movementForm = document.getElementById('movement-form');
    if (movementForm) {
        movementForm.addEventListener('submit', function () {
            var btn = document.getElementById('movement-submit');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Posting...';
        });
    }
</script>
@endpush