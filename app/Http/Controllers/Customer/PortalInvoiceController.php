<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OrderInvoice;

class PortalInvoiceController extends Controller
{
    public function index()
    {
        $invoices = OrderInvoice::with('order')
            ->where('customer_id', auth()->id())
            ->where('status', '!=', 'cancelled')
            ->latest('id')
            ->paginate(10);

        return view('portal.invoices.index', compact('invoices'));
    }

    /** Customers see the printable invoice directly, only their own */
    public function show($id)
    {
        $invoice = OrderInvoice::where('customer_id', auth()->id())
            ->where('status', '!=', 'cancelled')
            ->findOrFail($id);

        $invoice->load(['tenant', 'order', 'customer', 'payments']);

        return view('invoices.print', compact('invoice'));
    }
}