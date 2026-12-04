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
        Schema::create('merchant_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->onDelete('set null');

            // Pricing specific to this merchant/listing
            $table->decimal('merchant_price', 10, 2); // price charged by this merchant
            $table->decimal('compare_at_price', 10, 2)->nullable(); // strikethrough price
            $table->boolean('is_pricing_customizable')->default(false);

            // Merchant-specific SKU (can differ from product variant SKU)
            $table->string('merchant_sku')->index();

            // Market-specific pricing
            $table->decimal('market_price_adjustment', 10, 2)->default(0); // percentage or fixed adjustment
            $table->foreignId('market_id')->nullable()->constrained('markets')->onDelete('set null');

            // Status and approval workflow
            $table->enum('status', ['draft', 'pending_approval', 'approved', 'rejected', 'archived'])
                ->default('draft');
            $table->enum('approval_type', ['auto', 'manual'])->default('manual');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');

            // Inventory management
            $table->integer('inventory_quantity');
            $table->integer('inventory_manage') // 0 = merchant manages, 1 = platform manages
                ->default(0);

            $table->timestamps();

            $table->unique(['merchant_id', 'product_id', 'variant_id']);
            $table->index(['merchant_id', 'status']);
            $table->index(['merchant_id', 'market_id']);
            $table->index(['merchant_id', 'merchant_sku']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_products');
    }
};
