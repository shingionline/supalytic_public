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
            $table->enum('status', ['Approved', 'In Review', 'Inactive', 'Rejected'])->default('Approved')->after('google');
            $table->string('reason')->nullable()->after('status')->after('status');
            $table->integer('stock')->default(0)->after('sub_category_id');
            $table->string('url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('reason');
            $table->dropColumn('stock');
        });
    }
};
