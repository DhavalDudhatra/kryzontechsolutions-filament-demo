<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('merchant_id')->nullable()->constrained('merchants')->nullOnDelete()->index();
            $table->string('tax_classification', 20)->nullable()->index();
            $table->boolean('is_sold_by_merchant')->default(false)->index();
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('merchant_id');
            $table->dropColumn(['tax_classification', 'is_sold_by_merchant', 'start_at', 'end_at']);
        });
    }
};
