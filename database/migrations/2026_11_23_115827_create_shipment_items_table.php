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
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained('order_items')->onDelete('restrict');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('shipped_quantity')->default(0);
            $table->decimal('price', 10, 2);
            $table->unique(['shipment_id', 'order_item_id'], 'uq_shipment_items_shipment_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};
