<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\ProductionJob;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use App\Services\InventoryService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovementController extends Controller
{
    public function __construct(private InventoryService $service) {}

    public function store(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);
        $user = auth()->user();
        $isManager = $user->role === User::ROLE_UNIT_MANAGER;

        // A unit manager can only issue or scrap material for their own unit
        $allowedTypes = $isManager ? ['issue', 'scrap'] : array_keys(StockMovement::TYPES);

        $data = $request->validate([
            'type' => ['required', Rule::in($allowedTypes)],
            'quantity' => ['required', 'numeric', 'not_in:0'],
            'unit_id' => ['nullable', 'integer'],
            'production_job_id' => ['nullable', 'integer'],
            'reference' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $quantity = (float) $data['quantity'];

        if ($data['type'] !== 'adjustment' && $quantity < 0) {
            return back()->withInput()->with('error', 'The quantity must be positive for this movement type.');
        }

        $unitId = $isManager ? (int) $user->unit_id : ($data['unit_id'] ?? null);

        if ($isManager && !$unitId) {
            return back()->withInput()->with('error', 'Your account has no unit assigned.');
        }

        if ($unitId && !Unit::whereKey($unitId)->exists()) {
            return back()->withInput()->with('error', 'Invalid unit.');
        }

        $jobId = $data['production_job_id'] ?? null;

        if ($jobId && !ProductionJob::whereIn('unit_id', Unit::select('id'))->whereKey($jobId)->exists()) {
            return back()->withInput()->with('error', 'Invalid production job.');
        }

        try {
            $this->service->post(
                $item,
                $data['type'],
                $quantity,
                $unitId ? (int) $unitId : null,
                $jobId ? (int) $jobId : null,
                $data['reference'],
                $data['notes'] ?? null
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('inventory.show', $item->id)->with('success', 'Stock movement posted.');
    }
}