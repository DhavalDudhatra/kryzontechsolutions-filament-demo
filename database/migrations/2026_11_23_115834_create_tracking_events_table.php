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
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('tracking_number_id')->constrained('tracking_numbers')->onDelete('cascade');
            $table->string('event_type');
            $table->text('description')->nullable();
            $table->json('data')->nullable();
            $table->datetime('occurred_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
