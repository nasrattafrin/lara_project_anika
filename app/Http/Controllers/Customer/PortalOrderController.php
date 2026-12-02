<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Quotation;
use App\Services\OrderFileService;
use App\Services\QuotationService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\Audit;

class PortalOrderController extends Controller
{
    public function __construct(
        private QuotationService $quotations,
        private OrderFileService $files
    ) {}

    /** A customer can only open their own orders */
    private function myOrder($id): Order
    {
        return Order::where('customer_id', auth()->id())->findOrFail($id);
    }

    private function ensureLinked(): void
    {
        abort_unless(
            auth()->user()->tenant_id,
            403,
            'Your account is not linked to a printing press.'
        );
    }

    public function index()
    {
        $orders = Order::with('items')
            ->where('customer_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('portal.orders.index', compact('orders'));
    }

    public function create()
    {
        $this->ensureLinked();

        return view('portal.orders.create');
    }

    public function store(Request $request)
    {
        $this->ensureLinked();

        $validated = $request->validate([
            'product_name' => 'required|string|max:150',
            'process_type' => 'required|in:offset,digital,large_format,screen',
            'quantity' => 'required|integer|min:1',
            'deadline' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000',
            'artwork' => ['nullable', 'file', 'max:10240', 'mimes:pdf,png,jpg,jpeg,tif,tiff'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $order = Order::create([
                'tenant_id' => auth()->user()->tenant_id,
                'customer_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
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

            if ($request->hasFile('artwork')) {
                $this->files->store($order, $request->file('artwork'));
            }

            return $order;
        });

        return redirect()->route('portal.orders.show', $order->id)
            ->with('success', 'Your order request was sent. The printing press will send you a quotation.');
    }

    public function show($id)
    {
        $order = $this->myOrder($id);
        $order->load(['items', 'quotations', 'files.uploader']);

        return view('portal.orders.show', compact('order'));
    }

    /** Customer accepts the quotation sent to them */
    public function acceptQuotation($id)
    {
        $quotation = Quotation::findOrFail($id);
        $order = $this->myOrder($quotation->order_id);

        try {
            $this->quotations->accept($quotation);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('portal.orders.show', $order->id)
            ->with('success', 'Quotation accepted. Your order is confirmed.');
    }

    /** Customers can cancel before they accept a quotation */
    public function cancel(Request $request, $id)
    {
        $data = $request->validate([
            'cancel_reason' => 'required|string|max:255',
        ]);

        $order = $this->myOrder($id);

        if (!in_array($order->status, ['draft', 'quoted'], true)) {
            return back()->with('error', 'This order can no longer be cancelled online. Please contact the printing press.');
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

        return redirect()->route('portal.orders.show', $order->id)
            ->with('success', 'Order cancelled.');
    }

    /** Create a new draft from a delivered order */
    public function reorder($id)
    {
        $source = $this->myOrder($id);
        $source->load('items');

        if ($source->status !== 'delivered') {
            return back()->with('error', 'Only delivered orders can be reordered.');
        }

        $new = DB::transaction(function () use ($source) {
            $new = Order::create([
                'tenant_id' => $source->tenant_id,
                'customer_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'status' => 'draft',
                'deadline' => now()->addDays(14)->toDateString(),
                'notes' => 'Reorder of ' . $source->order_number,
                'total_amount' => 0,
            ]);

            foreach ($source->items as $item) {
                $new->items()->create([
                    'product_name' => $item->product_name,
                    'process_type' => $item->process_type,
                    'quantity' => $item->quantity,
                    'size' => $item->size,
                    'paper_type' => $item->paper_type,
                    'finishing' => $item->finishing,
                    'unit_price' => 0,
                    'total_price' => 0,
                ]);
            }

            return $new;
        });

        return redirect()->route('portal.orders.show', $new->id)
            ->with('success', 'A new draft was created from your previous order. Check the quantity and deadline.');
    }
}