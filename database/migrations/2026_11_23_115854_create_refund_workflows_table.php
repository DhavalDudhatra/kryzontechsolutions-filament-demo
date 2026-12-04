<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('refund_workflows', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('return_request_id')->constrained('return_requests')->onDelete('cascade');
            $table->string('status')->default('pending');
            $table->decimal('refund_amount', 10, 2);
            $table->string('refund_type')->default('original_payment');
            $table->datetime('processed_at')->nullable();
            $table->text('notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refund_workflows');
    }
};
