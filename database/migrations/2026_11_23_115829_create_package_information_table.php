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
        Schema::create('package_information', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('carrier_name')->nullable();
            $table->string('package_type')->nullable();
            $table->decimal('length', 6, 2)->nullable();
            $table->decimal('width', 6, 2)->nullable();
            $table->decimal('height', 6, 2)->nullable();
            $table->decimal('weight', 6, 2)->nullable();
            $table->string('weight_unit')->default('kg');
            $table->string('dimension_unit')->nullable();
            $table->text('notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_information');
    }
};
