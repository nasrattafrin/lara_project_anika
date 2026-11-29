<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class OrderFileService
{
    /**
     * Save an artwork file on the private disk, under a tenant-prefixed path,
     * and record it as a new version for the order.
     */
    public function store(Order $order, UploadedFile $file): OrderFile
    {
        $checksum = hash_file('sha256', $file->getRealPath());
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        $size = $file->getSize();
        $originalName = mb_substr($file->getClientOriginalName(), 0, 255);

        // Random file name, tenant and order in the path, never publicly reachable
        $key = $file->store("tenants/{$order->tenant_id}/orders/{$order->id}", 'local');

        if (!$key) {
            throw new RuntimeException('The file could not be saved.');
        }

        try {
            return DB::transaction(function () use ($order, $key, $originalName, $mime, $size, $checksum) {
                // Lock the order row so two uploads never get the same version
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                $version = (int) OrderFile::where('order_id', $locked->id)->max('version') + 1;

                return OrderFile::create([
                    'tenant_id' => $locked->tenant_id,
                    'order_id' => $locked->id,
                    'uploaded_by' => auth()->id(),
                    'version' => $version,
                    'original_name' => $originalName,
                    'object_key' => $key,
                    'mime_type' => $mime,
                    'size' => $size,
                    'checksum' => $checksum,
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($key);
            throw $e;
        }
    }
}