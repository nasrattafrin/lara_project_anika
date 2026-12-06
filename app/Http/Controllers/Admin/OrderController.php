<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\Audit;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Tenant isolation is applied automatically by the BelongsToTenant scope
          $query = Order::with(['items', 'customer'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items', 'customer', 'allocations.unit', 'jobs.unit', 'quotations', 'files.uploader', 'invoice']);

        return view('admin.orders.show', compact('order'));
    }

    public function create()
    {
        return view('admin.orders.create');
    }

    /** New orders always start as a draft. Pricing comes next (quotation). */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', Rule::exists('users', 'id')
                    ->where('tenant_id', auth()->user()->tenant_id)
                    ->where('role', 'customer'),],
            'product_name' => 'required|string|max:150',
            'process_type' => 'required|in:offset,digital,large_format,screen',
            'quantity' => 'required|integer|min:1',
            'deadline' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $order = DB::transaction(function () use ($validated) {

            $order = Order::create([
                'tenant_id' => auth()->user()->tenant_id,
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $validated['customer_id'] ?? null,
                'status' => 'draft',
                'deadline' => $validated['deadline'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => 0,
            ]);

            $order->items()->create([
                'product_name' => $validated['product_name'],
                'process_type' => $validated['process_type'],
                'quantity' => $validated['quantity'],
                'unit_price' => 0,
                'total_price' => 0,
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order saved as draft. Generate a quotation next.');
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Only deadline and notes can be edited here.
     * Status can change only through the workflow (quote, accept, allocate, production, cancel).
     */
    public function update(Request $request, Order $order)
    {
        if (!in_array($order->status, ['draft', 'quoted', 'confirmed'], true)) {
            return back()->with('error', 'This order can no longer be edited.');
        }

        $validated = $request->validate([
            'deadline' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order updated.');
    }

    /** Cancel an order that has not been allocated yet */
    public function cancel(Request $request, Order $order)
    {
        $data = $request->validate([
            'cancel_reason' => 'required|string|max:255',
            
            

        ]);
        

        if (!$order->canCancel()) {
            return back()->with('error', 'Only draft, quoted or confirmed orders can be cancelled.');
        }

        DB::transaction(function () use ($order, $data) {
            $order->quotations()->where('status', 'sent')->update(['status' => 'rejected']);
            Audit::log('order.cancelled', $order, "Order {$order->order_number} cancelled: {$data['cancel_reason']}");

            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => $data['cancel_reason'],
            ]);
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order cancelled.');
    }

    public function destroy(Order $order)
    {
        if (!in_array($order->status, ['draft', 'cancelled'], true)) {
            return back()->with('error', 'Only draft or cancelled orders can be deleted.');
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted.');
    }

        /** Make the old tracking link useless, for example when it was shared by mistake */
    public function regenerateTracking(Order $order)
    {
        $order->forceFill(['tracking_code' => Order::newTrackingCode()])->save();

        Audit::log('order.tracking_regenerated', $order, "Tracking code of {$order->order_number} was regenerated");

        return back()->with('success', 'A new tracking code was created. The old link no longer works.');
    }
}