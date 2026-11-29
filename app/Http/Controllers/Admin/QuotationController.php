<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Quotation;
use App\Services\QuotationService;
use DomainException;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(private QuotationService $service) {}

    /** Generate a new quotation version for an order */
    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'override_total' => 'nullable|numeric|min:1|max:99999999',
            'override_reason' => 'required_with:override_total|nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $quotation = $this->service->generate(
                $order,
                isset($data['override_total']) ? (float) $data['override_total'] : null,
                $data['override_reason'] ?? null,
                $data['notes'] ?? null
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('quotations.show', $quotation)
            ->with('success', "Quotation v{$quotation->version} generated. Order status: quoted.");
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['order.items', 'creator', 'acceptor']);

        return view('admin.quotations.show', compact('quotation'));
    }

    /** Record customer acceptance and confirm the order */
    public function accept(Quotation $quotation)
    {
        try {
            $this->service->accept($quotation);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $quotation->order_id)
            ->with('success', 'Quotation accepted. Order confirmed and ready for allocation.');
    }
}