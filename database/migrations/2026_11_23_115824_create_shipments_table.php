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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('merchant_id')->nullable()->constrained('merchants')->nullOnDelete();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('status')->default('pending');
            $table->string('carrier_reference')->nullable();
            $table->string('carrier_tracking_code')->nullable();
            $table->decimal('shipping_amount', 10, 2)->nullable();
            $table->datetime('shipped_at')->nullable();
            $table->datetime('delivered_at')->nullable();
            $table->unsignedInteger('failed_deliveries_count')->default(0);
            $table->text('notes')->nullable();
            $table->unique(['order_id', 'merchant_id', 'status', 'carrier_tracking_code'], 'uq_active_shipments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
