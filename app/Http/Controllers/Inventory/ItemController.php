<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\ProductionJob;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Services\InventoryService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function __construct(private InventoryService $service) {}

    public function index(Request $request)
    {
        $items = InventoryItem::orderBy('name')->get();
        $lowStock = $items->filter(fn ($i) => $i->is_active && $i->isLow());

        if ($request->boolean('low')) {
            $items = $lowStock;
        }

        // Wastage rate = scrap / issued
        $issued = abs((float) StockMovement::where('type', 'issue')->sum('qty_delta'));
        $scrap = abs((float) StockMovement::where('type', 'scrap')->sum('qty_delta'));
        $wastage = $issued > 0 ? round(($scrap / $issued) * 100, 1) : 0;

        return view('inventory.index', compact('items', 'lowStock', 'wastage'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $request->validate(['opening_quantity' => 'nullable|numeric|min:0']);

        $data = $this->validated($request);
        $opening = (float) ($request->input('opening_quantity') ?? 0);

        $item = InventoryItem::create($data + [
            'tenant_id' => auth()->user()->tenant_id,
            'quantity' => 0,
        ]);

        if ($opening > 0) {
            $this->service->post($item, 'receipt', $opening, null, null, 'Opening balance', null);
        }

        return redirect()->route('inventory.show', $item->id)->with('success', 'Item created.');
    }

    public function edit($id)
    {
        $item = InventoryItem::findOrFail($id);

        return view('inventory.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);
        $item->update($this->validated($request, $item));

        return redirect()->route('inventory.show', $item->id)->with('success', 'Item updated.');
    }

    public function show($id)
    {
        $item = InventoryItem::findOrFail($id);

        $movements = $item->movements()->with(['unit', 'job', 'creator'])->paginate(15);

        $units = Unit::where('status', 'active')->orderBy('name')->get();
        $jobs = ProductionJob::whereIn('unit_id', Unit::select('id'))
            ->whereIn('status', ['queued', 'printing', 'qc'])->latest('id')->get();

        return view('inventory.show', compact('item', 'movements', 'units', 'jobs'));
    }

    private function validated(Request $request, ?InventoryItem $item = null): array
    {
        $data = $request->validate([
            'sku' => [
                'required', 'string', 'max:50',
                Rule::unique('inventory_items', 'sku')
                    ->where('tenant_id', auth()->user()->tenant_id)
                    ->ignore($item?->id),
            ],
            'name' => 'required|string|max:150',
            'category' => ['required', Rule::in(array_keys(InventoryItem::CATEGORIES))],
            'measure_unit' => 'required|string|max:20',
            'reorder_level' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}