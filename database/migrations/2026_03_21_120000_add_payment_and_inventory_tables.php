<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('reserved')->default(0)->after('inventory');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('total_amount')->default(0)->after('status');
            $table->string('coupon_code')->nullable()->after('total_amount');
            $table->unsignedBigInteger('discount_amount')->default(0)->after('coupon_code');
        });

        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE orders MODIFY status ENUM('active','created','success','failed','cancelled','pending_payment') DEFAULT 'pending_payment'");
        }

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('driver');
            $table->string('reference')->unique();
            $table->unsignedBigInteger('amount');
            $table->string('status')->default('pending');
            $table->json('payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('inventory_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable();
            $table->unsignedInteger('quantity');
            $table->string('status')->default('reserved');
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_reservations');
        Schema::dropIfExists('payments');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'coupon_code', 'discount_amount']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('reserved');
        });
    }
};
