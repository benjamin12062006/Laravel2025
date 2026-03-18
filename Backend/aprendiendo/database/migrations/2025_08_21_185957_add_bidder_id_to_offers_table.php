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
        if (!Schema::hasColumn('offers', 'bidder_id')) {
            Schema::table('offers', function (Blueprint $table) {
                // $table->foreignIdFor(\App\Models\User::class, 'bidder_id')
                //       ->constrained('users')
                //       ->after('listing_id');
                $table->foreignIdFor(\App\Models\User::class, 'bidder_id')
                    ->constrained('users')
                    ->after('listing_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No hacer nada en el rollback, ya que la tabla offers se recrea completamente
        // en la migración create_offers_table
    }
};
