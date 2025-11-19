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
        Schema::table('email_clicks', function (Blueprint $table) {
            $table->string('ip')->after('email')->default('0.0.0.0');
            $table->string('city')->after('ip')->default('Unknown');
            $table->string('country')->after('city')->default('Unknown');
            $table->text('agent')->after('country')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_clicks', function (Blueprint $table) {
            $table->dropColumn('ip');
            $table->dropColumn('city');
            $table->dropColumn('country');
            $table->dropColumn('agent');
        });
    }
};
