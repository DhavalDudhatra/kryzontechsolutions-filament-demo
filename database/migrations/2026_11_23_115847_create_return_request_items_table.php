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
        Schema::create('return_request_items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('return_request_id')->constrained('return_requests')->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained('order_items')->onDelete('restrict');
            $table->unsignedInteger('quantity');
            $table->string('condition')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->unsignedInteger('original_shipped_quantity')->nullable();
            $table->unique(['return_request_id', 'order_item_id'], 'uq_return_request_items_request_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_request_items');
    }
};
