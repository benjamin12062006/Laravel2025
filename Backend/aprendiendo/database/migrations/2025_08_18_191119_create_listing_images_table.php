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
        Schema::create('listing_images', function (Blueprint $table) {
            $table->id();
            $table->timestamps(); 

            $table->string('filename'); // Nombre del archivo de la imagen

            $table->foreignIdFor( // Crea una columna para la llave foranea
                \App\Models\Listing::class, // Referencia al modelo Listing
            )->constrained('listings'); // Constrained crea la llave foranea y referencia la tabla listings
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_images');
    }
};
