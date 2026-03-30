<?php

namespace Database\Seeders;

use App\Models\Organisasi;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $pramuka = Organisasi::query()->firstOrCreate(['nama' => 'Pramuka']);
        Organisasi::query()->firstOrCreate(['nama' => 'PMR']);

        User::query()->firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Superadmin',
                'password' => Hash::make(env('SUPERADMIN_PASSWORD', 'password')),
                'role' => 'superadmin',
                'organisasi_id' => null,
            ],
        );

        User::query()->firstOrCreate(
            ['email' => 'admin@pramuka.local'],
            [
                'name' => 'Admin Pramuka',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'organisasi_id' => $pramuka->id,
            ],
        );

        $this->call(AnggotaSeeder::class);
    }
}
