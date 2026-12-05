<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('sku')->unique();
            $table->string('name');
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedInteger('inventory')->default(0);
            $table->json('attribute_value_ids')->nullable();
            $table->timestamps();
        });

        Schema::table('baskets', function (Blueprint $table) {
            $table->foreignId('product_variant_id')->nullable()->after('product_id');
        });

        Schema::table('order_products', function (Blueprint $table) {
            $table->foreignId('product_variant_id')->nullable()->after('product_id');
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type')->default('percent');
            $table->unsignedInteger('value');
            $table->unsignedBigInteger('min_order_amount')->default(0);
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('coupon_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_flash_sale')->default(false)->after('reserved');
            $table->timestamp('flash_sale_starts_at')->nullable()->after('is_flash_sale');
            $table->timestamp('flash_sale_ends_at')->nullable()->after('flash_sale_starts_at');
            $table->unsignedBigInteger('flash_sale_price')->nullable()->after('flash_sale_ends_at');
        });

    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_flash_sale', 'flash_sale_starts_at', 'flash_sale_ends_at', 'flash_sale_price']);
        });

        Schema::dropIfExists('coupon_redemptions');
        Schema::dropIfExists('coupons');

        Schema::table('order_products', function (Blueprint $table) {
            $table->dropColumn('product_variant_id');
        });

        Schema::table('baskets', function (Blueprint $table) {
            $table->dropColumn('product_variant_id');
        });

        Schema::dropIfExists('product_variants');
    }
};
