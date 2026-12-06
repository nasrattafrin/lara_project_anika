<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductionJob;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TrackingController extends Controller
{
    /** Search page. ?code=... goes straight to the order page. */
    public function index(Request $request)
    {
        if ($request->filled('code')) {
            $code = $this->normalize($request->input('code'));

            return redirect()->route('track.show', $code !== '' ? $code : 'invalid');
        }

        return $this->page('tracking.index', ['notFound' => false, 'code' => '']);
    }

    public function show(string $code)
    {
        $order = $this->find($code);

        if (!$order) {
            // Same message for a wrong code and for a hidden order
            return $this->page('tracking.index', ['notFound' => true, 'code' => $code], 404);
        }

        $order->load('items');

        $deliveredAt = ProductionJob::where('order_id', $order->id)->max('completed_at');

        return $this->page('tracking.show', [
            'order' => $order,
            'deliveredAt' => $deliveredAt ? Carbon::parse($deliveredAt) : null,
        ]);
    }

    private function normalize(string $raw): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $raw));
    }

    /**
     * The visitor is a guest, so the order is looked up without the tenant scope.
     * Deleted orders and presses that cannot use the system are treated as not found.
     */
    private function find(string $raw): ?Order
    {
        $code = $this->normalize($raw);

        if (strlen($code) !== 10) {
            return null;
        }

        $order = Order::withoutGlobalScope('tenant')->where('tracking_code', $code)->first();

        if (!$order) {
            return null;
        }

        $tenant = Tenant::find($order->tenant_id);

        if (!$tenant || !$tenant->canAccess()) {
            return null;
        }

        return $order->setRelation('tenant', $tenant);
    }

    private function page(string $view, array $data, int $status = 200)
    {
        return response()->view($view, $data, $status)->withHeaders([
            'Cache-Control' => 'no-store, private',
            'X-Robots-Tag' => 'noindex, nofollow',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }
}