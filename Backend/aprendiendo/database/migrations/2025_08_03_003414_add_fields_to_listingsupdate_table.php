<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void // Agregar nuevos campos a la tabla listings
    {
        Schema::table('listings', function (Blueprint $table) {
            // Agregar nuevos campos que NO existen
            $table->timestamp('published_at')->nullable(); // Fecha publicación
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['published_at']);
        });
    }
};
