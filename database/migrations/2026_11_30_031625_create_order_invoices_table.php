<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('invoice_number', 30);
            $table->date('issue_date');
            $table->date('due_date');

            $table->decimal('subtotal', 12, 2);      // price excluding tax
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);         // subtotal + tax - discount
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('cost_amount', 12, 2)->default(0); // direct production cost (for margin)

            $table->string('status', 20)->default('issued'); // issued, partially_paid, paid, cancelled
            $table->json('lines');
            $table->text('notes')->nullable();
            $table->string('void_reason')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tenant_id', 'invoice_number']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'due_date']);
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_invoices');
    }
};