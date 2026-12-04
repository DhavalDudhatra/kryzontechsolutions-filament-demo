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
        Schema::create('failed_deliveries', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('shipment_id')->nullOnDelete()->constrained('shipments');
            $table->string('tracking_code')->nullable();
            $table->string('reason')->nullable();
            $table->string('status')->default('pending');
            $table->unsignedInteger('retry_count')->default(0);
            $table->datetime('next_retry_at')->nullable();
            $table->text('attempt_log')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('failed_deliveries');
    }
};
