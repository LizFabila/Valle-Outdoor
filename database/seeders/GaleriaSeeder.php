<?php

namespace Database\Seeders;

use App\Models\FotoGaleria;
use Illuminate\Database\Seeder;

class GaleriaSeeder extends Seeder
{
    public function run(): void
    {
        $fotos = [
            ['parapente', 'El valle completo desde el parapente', 'Parapente'],
            ['rapel', 'Descenso junto a la cascada', 'Rapel'],
            ['bosque', 'Sendero entre encinos', 'Senderismo'],
            ['kayak', 'Mañana tranquila en la presa', 'Kayak'],
            ['rio', 'Pozas del río al final de la ruta', 'Senderismo'],
            ['escalada', 'Primera ruta de escalada en roca', 'Escalada'],
            ['perro', 'Nuestro guía de cuatro patas', 'El equipo'],
            ['arroyo', 'Arroyo después de la temporada de lluvias', 'Senderismo'],
        ];

        foreach ($fotos as $orden => [$archivo, $descripcion, $categoria]) {
            FotoGaleria::updateOrCreate(
                ['ruta' => "img/actividades/{$archivo}.jpg"],
                compact('descripcion', 'categoria', 'orden') + ['visible' => true],
            );
        }
    }
}
