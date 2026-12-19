<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ServicioSeeder::class,
            ReservaSeeder::class,
            ResenaSeeder::class,
            GaleriaSeeder::class,
        ]);
    }
}
