<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_invoice_id')->constrained('order_invoices')->cascadeOnDelete();

            $table->decimal('amount', 12, 2);
            $table->string('method', 20);
            $table->string('reference', 100)->nullable();
            $table->string('idempotency_key', 64);
            $table->date('paid_at');
            $table->string('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Duplicate protection
            $table->unique(['tenant_id', 'idempotency_key']);
            $table->unique(['tenant_id', 'method', 'reference']);
            $table->index('order_invoice_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_payments');
    }
};