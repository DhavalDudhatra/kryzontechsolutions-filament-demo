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
        Schema::create('carrier_configurations', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('restrict');
            $table->string('carrier_name');
            $table->string('provider')->nullable();
            $table->string('base_url')->nullable();
            $table->string('api_key')->nullable();
            $table->string('client_id')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carrier_configurations');
    }
};
