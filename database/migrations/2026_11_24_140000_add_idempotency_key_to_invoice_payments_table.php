<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_payments', function (Blueprint $table): void {
            $table->string('idempotency_key', 64)->nullable()->index();
        });

        Schema::table('invoice_payments', function (Blueprint $table): void {
            $table->unique(['invoice_id', 'idempotency_key']);
        });
    }

    public function down(): void
    {
        Schema::table('invoice_payments', function (Blueprint $table): void {
            $table->dropUnique(['invoice_id', 'idempotency_key']);
            $table->dropColumn('idempotency_key');
        });
    }
};
