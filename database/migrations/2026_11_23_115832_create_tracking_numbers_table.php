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
        Schema::create('tracking_numbers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('tracking_code')->unique();
            $table->string('carrier_name');
            $table->string('current_status')->nullable();
            $table->string('public_url')->nullable();
            $table->datetime('last_updated_at')->nullable();
            $table->boolean('is_public')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracking_numbers');
    }
};
