<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderInvoice;
use App\Services\InvoiceService;
use DomainException;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private InvoiceService $service) {}

    public function index(Request $request)
    {
        $query = OrderInvoice::with(['order', 'customer'])->latest('id');

        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->whereIn('status', OrderInvoice::OPEN_STATUSES)
                    ->whereDate('due_date', '<', today());
            } else {
                $query->where('status', $request->status);
            }
        }

        $invoices = $query->paginate(15)->withQueryString();

        return view('finance.invoices.index', compact('invoices'));
    }

    /** Delivered orders that do not have an invoice yet */
    public function create()
    {
        $orders = Order::with(['items', 'customer'])
            ->where('status', 'delivered')
            ->whereDoesntHave('invoice')
            ->latest()
            ->get();

        return view('finance.invoices.create', compact('orders'));
    }

    public function createForOrder(Order $order)
    {
        if ($order->status !== 'delivered' || $order->invoice) {
            return redirect()->route('finance.invoices.create')
                ->with('error', 'This order cannot be invoiced.');
        }

        $order->load(['items', 'customer']);

        return view('finance.invoices.create_for_order', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'due_days' => 'required|integer|min:0|max:365',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $invoice = $this->service->createForOrder(
                $order,
                (int) $data['due_days'],
                (float) ($data['discount'] ?? 0),
                $data['notes'] ?? null
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('finance.invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} created.");
    }

    public function show(OrderInvoice $invoice)
    {
        $invoice->load(['order', 'customer', 'payments.recorder', 'creator']);

        return view('finance.invoices.show', compact('invoice'));
    }

    public function print(OrderInvoice $invoice)
    {
        $invoice->load(['tenant', 'order', 'customer', 'payments']);

        return view('invoices.print', compact('invoice'));
    }

    public function void(Request $request, OrderInvoice $invoice)
    {
        $data = $request->validate([
            'void_reason' => 'required|string|max:255',
        ]);

        try {
            $this->service->void($invoice, $data['void_reason']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('finance.invoices.show', $invoice)
            ->with('success', 'Invoice voided. You can create a new one for this order.');
    }
}