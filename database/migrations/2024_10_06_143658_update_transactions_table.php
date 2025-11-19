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
        Schema::table('transactions', function (Blueprint $table) {
            $table->integer('order_id')->nullable()->after('user_id');
            $table->integer('order_product_id')->nullable()->after('order_id');
            $table->integer('fee_percent')->nullable()->after('order_product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('order_id');
            $table->dropColumn('order_product_id');
            $table->dropColumn('fee_percent');
        });
    }
};
