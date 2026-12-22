<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Los catálogos fijos (roles, días, estados de pago y de opinión, motivos de rechazo)
 * se insertan en la migración. Aquí van los datos de ejemplo para desarrollo.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CatalogoSeeder::class,
            UserSeeder::class,
            ActividadSeeder::class,
            ReservaSeeder::class,
            OpinionSeeder::class,
            GaleriaSeeder::class,
        ]);
    }
}
