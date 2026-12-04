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
        Schema::create('return_shipments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('return_request_id')->constrained('return_requests')->onDelete('cascade');
            $table->string('status')->default('planned');
            $table->string('carrier_tracking_code')->nullable();
            $table->string('carrier_reference')->nullable();
            $table->unsignedInteger('failed_deliveries_count')->default(0);
            $table->datetime('received_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_shipments');
    }
};
