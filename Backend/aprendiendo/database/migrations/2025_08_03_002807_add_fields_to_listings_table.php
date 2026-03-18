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
        Schema::table('listings', function (Blueprint $table) {
            $table->unsignedBigInteger('beds');
            $table->unsignedBigInteger('baths');
            $table->unsignedBigInteger('area'); 

            $table->tinyText('city');
            $table->tinyText('state');
            $table->tinyText('country');
            $table->tinyText('street');

            $table->unsignedInteger('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['beds', 'baths', 'area', 'city', 'state', 'country', 'street', 'price']);
        });
    }
};
