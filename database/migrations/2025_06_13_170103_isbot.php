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
        Schema::table('site_visitors', function (Blueprint $table) {
            $table->boolean('isbot')->default(false)->after('agent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_visitors', function (Blueprint $table) {
            if (Schema::hasColumn('site_visitors', 'isbot')) {
                $table->dropColumn('isbot');
            }
        });
    }
};
