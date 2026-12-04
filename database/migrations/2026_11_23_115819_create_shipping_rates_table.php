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
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('shipping_method_id')->nullable()->constrained('shipping_methods')->nullOnDelete();
            $table->foreignId('shipping_zone_id')->nullable()->constrained('shipping_zones')->nullOnDelete();
            $table->string('from_country')->nullable();
            $table->string('from_postcode')->nullable();
            $table->string('to_country')->nullable();
            $table->string('to_postcode')->nullable();
            $table->decimal('base_rate', 10, 2)->default(0);
            $table->decimal('free_rate_after', 10, 2)->nullable();
            $table->decimal('rate_per_unit', 10, 2)->default(0);
            $table->decimal('min_order_value', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
