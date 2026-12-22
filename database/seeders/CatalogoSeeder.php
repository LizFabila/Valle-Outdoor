<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Zona;
use Illuminate\Database\Seeder;

/** Zonas de Valle de Bravo y categorías de actividad. */
class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Presa de Valle de Bravo', 'Embarcadero municipal y orillas de la presa.'],
            ['Cascada Velo de Novia', 'Parque Velo de Novia, Avándaro.'],
            ['Cerro de la Torre', 'Despegue de vuelo libre sobre el valle.'],
            ['La Peña', 'Paredes de roca junto al centro del pueblo.'],
            ['Bosque de Avándaro', 'Senderos entre encinos, pinos y arroyos.'],
        ] as [$nombre, $descripcion]) {
            Zona::updateOrCreate(['nombre' => $nombre], ['descripcion' => $descripcion]);
        }

        foreach (['Rapel', 'Senderismo', 'Parapente', 'Escalada', 'Kayak'] as $nombre) {
            Categoria::updateOrCreate(['slug' => strtolower($nombre)], ['nombre' => $nombre]);
        }
    }
}
