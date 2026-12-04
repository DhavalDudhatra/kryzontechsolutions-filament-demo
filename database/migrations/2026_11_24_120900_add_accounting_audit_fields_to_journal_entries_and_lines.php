<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('journal_entries', function (Blueprint $table): void {
            $table->foreignId('legal_entity_id')->nullable()->constrained();
            $table->timestamp('posted_at')->nullable();
            $table->timestamp('reversed_at')->nullable();
            $table->foreignId('reversal_of_id')->nullable()->constrained('journal_entries');
            $table->foreignId('posted_by')->nullable()->constrained('users');
            $table->foreignId('reversed_by')->nullable()->constrained('users');
            $table->index(['legal_entity_id', 'posted_at']);
        });

        Schema::table('journal_lines', function (Blueprint $table): void {
            $table->boolean('is_reversal')->default(false)->index();
        });
    }

    public function down(): void
    {
        Schema::table('journal_lines', function (Blueprint $table): void {
            $table->dropColumn('is_reversal');
        });
        Schema::table('journal_entries', function (Blueprint $table): void {
            $table->dropIndex(['legal_entity_id', 'posted_at']);
            $table->dropForeign(['reversal_of_id']);
            $table->dropForeign(['posted_by']);
            $table->dropForeign(['legal_entity_id']);
            $table->dropColumn(['posted_at', 'reversed_at', 'reversal_of_id', 'posted_by', 'reversed_by', 'legal_entity_id']);
        });
    }
};
