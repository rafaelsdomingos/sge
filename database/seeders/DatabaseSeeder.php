<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => 'Coord EPAV',
            'email' => 'epav@example.com',
        ]);

        User::factory()->create([
            'name' => 'Coord EPD',
            'email' => 'epd@example.com',
        ]);

        User::factory()->create([
            'name' => 'Coord EPM',
            'email' => 'emp@example.com',
        ]);
    }
}
