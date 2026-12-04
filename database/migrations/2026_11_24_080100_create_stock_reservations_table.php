<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_reservations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->foreignId('order_id')->nullable();
            $table->string('order_type')->default('purchase_order'); // purchase_order, sale_order, etc.
            $table->foreignId('created_by')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'warehouse_id']);
            $table->index('order_type');
            $table->index('created_at');

            // Soft delete is not used here to ensure reservations are always valid
            // or can be properly cleaned up
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_reservations');
    }
};
