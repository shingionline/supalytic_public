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
        Schema::table('users', function (Blueprint $table) {
            $table->string('business_name')->nullable()->after('email');
            $table->string('business_address')->nullable()->after('business_name');
            $table->string('business_building')->nullable()->after('business_address');
            $table->string('business_unit_number')->nullable()->after('business_building');
            $table->string('business_suburb')->nullable()->after('business_unit_number');
            $table->string('business_city')->nullable()->after('business_suburb');
            $table->string('business_postal_code')->nullable()->after('business_city');
            $table->string('business_province')->nullable()->after('business_postal_code');
            $table->string('business_country')->nullable()->after('business_province');
            $table->string('business_phone')->nullable()->after('business_country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('business_name');
            $table->dropColumn('business_address');
            $table->dropColumn('business_building');
            $table->dropColumn('business_unit_number');
            $table->dropColumn('business_suburb');
            $table->dropColumn('business_city');
            $table->dropColumn('business_postal_code');
            $table->dropColumn('business_province');
            $table->dropColumn('business_country');
            $table->dropColumn('business_phone');
        });
    }
};
