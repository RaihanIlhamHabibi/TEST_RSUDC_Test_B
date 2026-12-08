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
        // Akun admin default.
        User::factory()->create([
            'name' => 'Administrator SIMANTAP',
            'email' => 'admin@rsudcengkareng.go.id',
        ]);

        $this->call([
            PegawaiSeeder::class,
            TimSeeder::class,
        ]);
    }
}
