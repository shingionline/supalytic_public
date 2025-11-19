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
        Schema::table('business_links', function (Blueprint $table) {
            $table->text('link_error')->after('email_check');
            $table->text('email_error')->after('link_error');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_links', function (Blueprint $table) {
            $table->dropColumn('link_error');
            $table->dropColumn('email_error');
        });
    }
};
