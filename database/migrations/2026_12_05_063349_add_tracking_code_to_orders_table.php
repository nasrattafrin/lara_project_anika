<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_code', 12)->nullable()->unique()->after('order_number');
        });

        // Give a code to the orders that already exist
        $used = [];

        DB::table('orders')->whereNull('tracking_code')->orderBy('id')->chunkById(200, function ($orders) use (&$used) {
            foreach ($orders as $order) {
                do {
                    $code = '';

                    for ($i = 0; $i < 10; $i++) {
                        $code .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
                    }
                } while (isset($used[$code]) || DB::table('orders')->where('tracking_code', $code)->exists());

                $used[$code] = true;

                DB::table('orders')->where('id', $order->id)->update(['tracking_code' => $code]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['tracking_code']);
            $table->dropColumn('tracking_code');
        });
    }
};