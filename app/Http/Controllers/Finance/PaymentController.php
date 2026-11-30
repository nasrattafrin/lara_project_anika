<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\OrderInvoice;
use App\Models\OrderPayment;
use App\Services\InvoiceService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(private InvoiceService $service) {}

    public function index()
    {
        $payments = OrderPayment::with(['invoice.order', 'recorder'])
            ->latest('id')
            ->paginate(20);

        return view('finance.payments.index', compact('payments'));
    }

    public function store(Request $request, OrderInvoice $invoice)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => ['required', Rule::in(array_keys(OrderPayment::METHODS))],
            'reference' => [
                Rule::requiredIf($request->input('method') !== 'cash'),
                'nullable', 'string', 'max:100',
            ],
            'paid_at' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:255',
            'idempotency_key' => 'required|string|max:64',
        ]);

        try {
            $this->service->recordPayment(
                $invoice,
                (float) $data['amount'],
                $data['method'],
                $data['reference'] ?? null,
                $data['idempotency_key'],
                $data['paid_at'],
                $data['notes'] ?? null
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('finance.invoices.show', $invoice)
            ->with('success', 'Payment recorded.');
    }
}