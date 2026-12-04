<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currency_conversion_records', function (Blueprint $table): void {
            $table->id();
            $table->string('from_currency', 5);
            $table->string('to_currency', 5);
            $table->decimal('rate', 12, 8);
            $table->date('effective_at');
            $table->string('source', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currency_conversion_records');
    }
};
