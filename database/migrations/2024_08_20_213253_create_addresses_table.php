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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->boolean('selected')->default(0);
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->string('street_address');
            $table->string('business_name')->nullable();
            $table->string('building')->nullable();
            $table->string('unit_number')->nullable();
            $table->string('suburb');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code');
            $table->string('country')->default('ZA');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
