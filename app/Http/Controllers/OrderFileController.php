<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderFile;
use App\Models\User;
use App\Services\OrderFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderFileController extends Controller
{
    public function __construct(private OrderFileService $files) {}

    /** Upload a new artwork version */
    public function store(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        if (!in_array($order->status, ['draft', 'quoted', 'confirmed'], true)) {
            return back()->with('error', 'Files can no longer be added to this order.');
        }

        $request->validateWithBag('artwork', [
            'artwork' => ['required', 'file', 'max:10240', 'mimes:pdf,png,jpg,jpeg,tif,tiff'],
        ]);

        $file = $this->files->store($order, $request->file('artwork'));

        return back()->with('success', "Artwork uploaded as version {$file->version}.");
    }

    /** Download only through the app, never by a public URL */
    public function download(OrderFile $file)
    {
        $order = Order::findOrFail($file->order_id);
        $this->authorizeOrder($order);

        abort_unless(Storage::disk('local')->exists($file->object_key), 404);

        return Storage::disk('local')->download(
            $file->object_key,
            $file->original_name,
            ['X-Content-Type-Options' => 'nosniff']
        );
    }

    /** Customers can only touch their own orders. Press staff are limited by the tenant scope. */
    private function authorizeOrder(Order $order): void
    {
        $user = auth()->user();

        if ($user->role === User::ROLE_CUSTOMER && (int) $order->customer_id !== (int) $user->id) {
            abort(404);
        }
    }
}