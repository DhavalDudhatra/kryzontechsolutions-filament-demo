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
        if (! Schema::hasTable('categories')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table): void {
            if (! Schema::hasColumn('categories', 'parent_id')) {
                $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            }

            if (! Schema::hasColumn('categories', 'slug')) {
                $table->string('slug')->nullable();
            }
        });

        if (! Schema::hasIndex('categories', 'categories_slug_unique', 'unique')) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->unique('slug');
            });
        }

        $hasParentIndex = collect(Schema::getIndexes('categories'))
            ->contains(fn (array $index): bool => ($index['columns'][0] ?? null) === 'parent_id'
                || $index['name'] === 'categories_parent_id_index');

        if (! $hasParentIndex) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->index('parent_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('categories')) {
            return;
        }

        if (Schema::hasIndex('categories', 'categories_slug_unique', 'unique')) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->dropUnique('categories_slug_unique');
            });
        }

        if (Schema::hasColumn('categories', 'parent_id')) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('parent_id');
            });
        }

        if (Schema::hasColumn('categories', 'slug')) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->dropColumn('slug');
            });
        }
    }
};
