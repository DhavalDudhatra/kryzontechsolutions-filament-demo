<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('legal_entity_id')->constrained();
            $table->string('tax_jurisdiction', 100);
            $table->string('tax_type', 100);
            $table->date('tax_period_start');
            $table->date('tax_period_end');
            $table->decimal('taxable_amount', 14, 2);
            $table->decimal('tax_amount', 14, 2);
            $table->decimal('tax_rate', 6, 4);
            $table->string('status')->default('recorded');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_records');
    }
};
