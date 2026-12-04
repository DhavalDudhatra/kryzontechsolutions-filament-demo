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
        if (! Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'slug')) {
                $table->string('slug')->nullable();
            }

            if (! Schema::hasColumn('products', 'status')) {
                $table->string('status', 20)->default('draft');
            }

            if (! Schema::hasColumn('products', 'sku')) {
                $table->string('sku', 50)->nullable();
            }

            if (! Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode', 50)->nullable();
            }

            if (! Schema::hasColumn('products', 'brand_id')) {
                $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            }

            if (! Schema::hasColumn('products', 'is_approved')) {
                $table->boolean('is_approved')->default(false);
            }
        });

        $this->addIndexes();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        if (Schema::hasIndex('products', 'products_status_created_at_index')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropIndex('products_status_created_at_index');
            });
        }

        if (Schema::hasIndex('products', 'products_category_id_index')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropIndex('products_category_id_index');
            });
        }

        if (Schema::hasIndex('products', 'products_status_index')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropIndex('products_status_index');
            });
        }

        if (Schema::hasIndex('products', 'products_slug_unique', 'unique')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropUnique('products_slug_unique');
            });
        }

        Schema::table('products', function (Blueprint $table): void {
            if (Schema::hasColumn('products', 'brand_id')) {
                $table->dropConstrainedForeignId('brand_id');
            }

            $columns = array_values(array_filter(
                ['slug', 'status', 'sku', 'barcode', 'is_approved'],
                fn (string $column): bool => Schema::hasColumn('products', $column),
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }

    /**
     * Add catalogue indexes only when the underlying columns and indexes are safe.
     */
    private function addIndexes(): void
    {
        if (! Schema::hasIndex('products', 'products_slug_unique', 'unique')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->unique('slug');
            });
        }

        if (! Schema::hasIndex('products', 'products_status_index')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->index('status');
            });
        }

        if (! Schema::hasIndex('products', ['category_id'])) {
            Schema::table('products', function (Blueprint $table): void {
                $table->index('category_id');
            });
        }

        if (! Schema::hasIndex('products', 'products_status_created_at_index')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->index(['status', 'created_at']);
            });
        }

        $hasBrandIndex = collect(Schema::getIndexes('products'))
            ->contains(fn (array $index): bool => ($index['columns'][0] ?? null) === 'brand_id');

        if (! $hasBrandIndex) {
            Schema::table('products', function (Blueprint $table): void {
                $table->index('brand_id');
            });
        }
    }
};
