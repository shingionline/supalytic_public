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
        Schema::table('products', function (Blueprint $table) {
            $table->float('length_cm', 8, 1)->change();
            $table->float('width_cm', 8, 1)->change();
            $table->float('height_cm', 8, 1)->change();
            $table->float('weight_kg', 8, 1)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('length_cm')->change();
            $table->integer('width_cm')->change();
            $table->integer('height_cm')->change();
            $table->integer('weight_kg')->change();
        });
    }
};
