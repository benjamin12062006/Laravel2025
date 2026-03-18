<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory(10)->create();

        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        \App\Models\User::factory()->create([
            'name' => 'Test User2',
            'email' => 'test2@example.com',
        ]);
        \App\Models\User::factory()->create([
            'name' => 'Test User3',
            'email' => 'test3@example.com',
        ]);
        \App\Models\Listing::factory(10)->create([
            'by_user_id' => 1 // Asignar todas las listings al usuario con ID 1
        ]);
        // Actualizar todos los listings existentes
        // \App\Models\Listing::query()->update(['by_user_id' => 1]);
        \App\Models\Listing::factory(10)->create([
            'by_user_id' => 2
        ]);
        // actualizar el usuario 13 para poner como admin
        \App\Models\User::query()->where('id', 13)->update(['is_admin' => true]);

    }
}
