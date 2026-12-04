<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_reports', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('report_type', 40);
            $table->string('format', 10)->default('csv');
            $table->string('frequency', 20)->default('daily');
            $table->json('recipients');
            $table->json('filters')->nullable();
            $table->foreignId('merchant_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamp('next_run_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'next_run_at']);
        });

        Schema::create('report_exports', function (Blueprint $table): void {
            $table->id();
            $table->string('report_type', 40);
            $table->string('format', 10);
            $table->json('filters')->nullable();
            $table->string('filters_hash', 64);
            $table->string('deduplication_key', 64)->unique();
            $table->string('status', 20)->default('pending');
            $table->string('file_path')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedInteger('generated_rows')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreignId('merchant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('scheduled_report_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['report_type', 'status']);
            $table->index(['user_id', 'created_at']);
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_exports');
        Schema::dropIfExists('scheduled_reports');
    }
};
