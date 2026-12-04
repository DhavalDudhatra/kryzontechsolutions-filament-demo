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
        Schema::create('return_shipment_items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('return_shipment_id')->constrained('return_shipments')->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained('order_items')->onDelete('restrict');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('received_quantity')->default(0);
            $table->unique(['return_shipment_id', 'order_item_id'], 'uq_return_shipment_items_shipment_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_shipment_items');
    }
};
