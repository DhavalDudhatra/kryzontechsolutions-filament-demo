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
        if (! Schema::hasTable('orders')) {
            return;
        }

        if (Schema::hasColumn('orders', 'user_id') && ! Schema::hasIndex('orders', ['user_id'])) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->index('user_id');
            });
        }

        if (Schema::hasColumn('orders', 'user_id')
            && Schema::hasColumn('orders', 'created_at')
            && ! Schema::hasIndex('orders', 'orders_user_id_created_at_index')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->index(['user_id', 'created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('orders')) {
            return;
        }

        if (Schema::hasIndex('orders', 'orders_user_id_created_at_index')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropIndex('orders_user_id_created_at_index');
            });
        }

        if (Schema::hasIndex('orders', 'orders_user_id_index')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropIndex('orders_user_id_index');
            });
        }
    }
};
