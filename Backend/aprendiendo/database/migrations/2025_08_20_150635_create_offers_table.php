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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            // Establecemos una relación de clave foránea.
            // 'foreignIdFor' crea una columna para la clave foránea basándose en el modelo proporcionado (Listing::class).
            // El segundo argumento, 'listing_id', es el nombre de la columna que contendrá el ID del listing al que pertenece la oferta.
            // 'constrained('listings')' especifica que esta columna está restringida a la tabla 'listings', asegurando la integridad referencial.
            $table->foreignIdFor( 
                \App\Models\Listing::class,
                'listing_id'
            )->constrained('listings');

            // Definimos una columna de tipo entero grande sin signo para el monto de la oferta.
            // 'unsignedBigInteger' es ideal para valores numéricos grandes y no negativos, como precios o cantidades.
            $table->unsignedBigInteger('amount'); // Monto de la oferta

            // Definimos una columna de tipo timestamp que puede ser nula.
            // 'timestamp' registra la fecha y hora, y 'nullable' permite que este campo esté vacío.
            // Esto es útil para registrar el momento exacto en que la oferta es aceptada,
            // y al ser nulable, indica que la oferta aún no ha sido aceptada.
            $table->timestamp('accepted_at')->nullable(); 
            $table->timestamp('rejected_at')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
