<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_periods', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('legal_entity_id')->constrained();
            $table->string('period_number');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('open');
            $table->boolean('is_active')->default(true);
            $table->date('closed_at')->nullable();
            $table->timestamps();
            $table->unique(['legal_entity_id', 'period_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_periods');
    }
};
