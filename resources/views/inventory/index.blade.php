@extends('layouts.master')

@section('title', 'Inventory')

@section('content')
    <div class="page-title">
        <div class="title_left"><h3>Inventory</h3></div>
        <div class="title_right">
            @if(auth()->user()->role === 'press_responsible')
                <a href="{{ route('inventory.create') }}" class="btn btn-primary pull-right">
                    <i class="fa fa-plus"></i> Add Item
                </a>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    @if($lowStock->count() > 0)
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-triangle"></i>
            <strong>{{ $lowStock->count() }} item(s) are at or below the reorder level:</strong>
            {{ $lowStock->pluck('name')->implode(', ') }}.
            <a href="{{ route('inventory.index', ['low' => 1]) }}">Show only low stock</a>
        </div>
    @endif

    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="x_panel text-center">
                <div class="x_content">
                    <div class="text-muted">Items</div>
                    <div style="font-size:24px; font-weight:bold;">{{ $items->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="x_panel text-center">
                <div class="x_content">
                    <div class="text-muted">Low stock</div>
                    <div style="font-size:24px; font-weight:bold;" class="{{ $lowStock->count() ? 'text-danger' : '' }}">{{ $lowStock->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="x_panel text-center">
                <div class="x_content">
                    <div class="text-muted">Wastage rate (scrap / issued)</div>
                    <div style="font-size:24px; font-weight:bold;">{{ $wastage }}%</div>
                </div>
            </div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>SKU</th><th>Item</th><th>Category</th>
                        <th class="text-right">In stock</th><th class="text-right">Reorder level</th>
                        <th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $item->sku }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->categoryLabel() }}</td>
                            <td class="text-right">
                                {{ rtrim(rtrim(number_format((float) $item->quantity, 3), '0'), '.') }} {{ $item->measure_unit }}
                            </td>
                            <td class="text-right">{{ rtrim(rtrim(number_format((float) $item->reorder_level, 3), '0'), '.') }}</td>
                            <td>
                                @if(!$item->is_active)
                                    <span class="label label-default">Inactive</span>
                                @elseif($item->isLow())
                                    <span class="label label-danger">Low stock</span>
                                @else
                                    <span class="label label-success">OK</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('inventory.show', $item->id) }}" class="btn btn-xs btn-primary">Open</a>
                                @if(auth()->user()->role === 'press_responsible')
                                    <a href="{{ route('inventory.edit', $item->id) }}" class="btn btn-xs btn-info">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No inventory items yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection