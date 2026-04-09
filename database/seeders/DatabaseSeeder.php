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
            'name' => 'ipan',
            'email' => 'ipansaepulmilal13@gmail.com',
            'password' => 'Ipanmilal13'
        ]);

        // $this->call([
        //     mahasiswaseeder::class,
        //     jurusanseeder::class,
        // ]);
    }
}
