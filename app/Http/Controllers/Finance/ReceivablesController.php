<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\OrderInvoice;

class ReceivablesController extends Controller
{
    public function index()
    {
        $invoices = OrderInvoice::with(['customer', 'order'])
            ->whereIn('status', OrderInvoice::OPEN_STATUSES)
            ->orderBy('due_date')
            ->get();

        $bands = [
            'Not yet due' => 0.0,
            '1-30 days' => 0.0,
            '31-60 days' => 0.0,
            '61-90 days' => 0.0,
            '90+ days' => 0.0,
        ];

        foreach ($invoices as $invoice) {
            $bands[$invoice->agingBand()] += $invoice->balance();
        }

        $byCustomer = $invoices
            ->groupBy(fn ($i) => $i->customer->name ?? 'Walk-in customer')
            ->map(fn ($group) => round($group->sum(fn ($i) => $i->balance()), 2))
            ->sortDesc();

        return view('finance.receivables', compact('invoices', 'bands', 'byCustomer'));
    }
}