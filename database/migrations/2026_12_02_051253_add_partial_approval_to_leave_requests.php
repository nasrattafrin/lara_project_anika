<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->unsignedSmallInteger('approved_days')->default(0)->after('days');
            $table->json('approved_dates')->nullable()->after('approved_days');
            $table->boolean('rest_as_unpaid')->default(false)->after('approved_dates');
        });

        // Requests approved before this feature were approved in full
        DB::table('leave_requests')->where('status', 'approved')->update(['approved_days' => DB::raw('days')]);
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropColumn(['approved_days', 'approved_dates', 'rest_as_unpaid']);
        });
    }
};