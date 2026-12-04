<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debit_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('legal_entity_id')->constrained();
            $table->foreignId('supplier_bill_id')->nullable()->constrained('supplier_bills');
            $table->string('debit_note_number');
            $table->decimal('amount', 14, 2);
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debit_notes');
    }
};
