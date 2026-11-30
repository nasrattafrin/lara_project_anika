<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('production_job_id')->constrained('production_jobs')->cascadeOnDelete();
            $table->foreignId('from_unit_id')->constrained('units');
            $table->foreignId('to_unit_id')->constrained('units');

            // requested, approved, handed_over, completed, rejected, cancelled
            $table->string('status', 20)->default('requested');
            $table->string('reason');
            $table->unsignedInteger('remaining_quantity');
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->string('decision_note')->nullable();

            $table->foreignId('handover_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('handover_quantity')->nullable();
            $table->string('handover_note')->nullable();
            $table->timestamp('handed_over_at')->nullable();

            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('received_quantity')->nullable();
            $table->string('receive_note')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['tenant_id', 'status']);
            $table->index(['production_job_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_transfers');
    }
};