<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\FotoGaleria;
use Illuminate\Database\Seeder;

class GaleriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = Categoria::pluck('id', 'slug');

        // [archivo, descripción, categoría (null = "El equipo")]
        $fotos = [
            ['parapente', 'El valle completo desde el parapente', 'parapente'],
            ['rapel', 'Descenso junto a la cascada', 'rapel'],
            ['bosque', 'Sendero entre encinos', 'senderismo'],
            ['kayak', 'Mañana tranquila en la presa', 'kayak'],
            ['rio', 'Pozas del río al final de la ruta', 'senderismo'],
            ['escalada', 'Primera ruta de escalada en roca', 'escalada'],
            ['perro', 'Nuestro guía de cuatro patas', null],
            ['arroyo', 'Arroyo después de la temporada de lluvias', 'senderismo'],
        ];

        foreach ($fotos as $orden => [$archivo, $descripcion, $categoria]) {
            FotoGaleria::updateOrCreate(['ruta' => "img/actividades/{$archivo}.jpg"], [
                'descripcion' => $descripcion,
                'categoria_id' => $categoria ? $categorias[$categoria] : null,
                'orden' => $orden,
                'visible' => true,
            ]);
        }
    }
}
