<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('status_tmp')->default('pending_payment');
            });

            DB::table('orders')->update([
                'status_tmp' => DB::raw('status'),
            ]);

            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('status');
            });

            Schema::table('orders', function (Blueprint $table) {
                $table->renameColumn('status_tmp', 'status');
            });

            return;
        }

        DB::statement("ALTER TABLE orders MODIFY status VARCHAR(50) NOT NULL DEFAULT 'pending_payment'");
    }

    public function down(): void
    {
        //
    }
};
