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
        Schema::table('channels', function (Blueprint $table) {
            $table->integer('months')->after('started')->nullable();
            $table->double('subscriberRate', 10, 0)->after('months')->nullable();
            $table->double('rank', 10, 0)->after('subscriberRate')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('channels', function (Blueprint $table) {
            $table->dropColumn('months');
            $table->dropColumn('subscriberRate');
            $table->dropColumn('rank');
        });
    }
};
