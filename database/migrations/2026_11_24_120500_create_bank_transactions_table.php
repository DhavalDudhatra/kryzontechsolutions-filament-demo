<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bank_account_id')->constrained();
            $table->foreignId('legal_entity_id')->nullable()->constrained();
            $table->string('transaction_reference')->unique();
            $table->date('transaction_date');
            $table->string('description');
            $table->decimal('amount', 14, 2);
            $table->string('direction')->default('credit'); // credit = inbound, debit = outbound
            $table->string('status')->default('pending'); // pending, reconciled, failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_transactions');
    }
};
