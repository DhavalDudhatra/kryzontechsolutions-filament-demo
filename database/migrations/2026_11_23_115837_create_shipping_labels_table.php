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
        Schema::create('shipping_labels', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('label_number')->unique();
            $table->string('file_path')->nullable();
            $table->boolean('is_printed')->default(false);
            $table->datetime('printed_at')->nullable();
            $table->unsignedInteger('created_by_user_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_labels');
    }
};
