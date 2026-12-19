<?php

namespace Database\Seeders;

use App\Models\Resena;
use App\Models\Servicio;
use Illuminate\Database\Seeder;

/** Reseñas de ejemplo. En producción solo se crean desde reservas confirmadas. */
class ResenaSeeder extends Seeder
{
    public function run(): void
    {
        $s = Servicio::pluck('id', 'slug');

        $resenas = [
            ['Mariana R.', 'kayak', 5, 'El amanecer en la presa fue increíble. El guía nos explicó todo con mucha paciencia antes de meternos al agua.', 30],
            ['Lucía H.', 'senderismo', 5, 'Ruta tranquila y una vista preciosa del valle. Ideal si vas con niños o es tu primera vez.', 28],
            ['Diego M.', 'parapente', 5, 'Tenía miedo de las alturas y el piloto me dio toda la confianza. Lo volvería a hacer mañana.', 14],
            ['Fernanda T.', 'rapel', 5, 'Bajar junto a la cascada fue lo mejor del viaje. Revisaron el equipo varias veces, se nota que cuidan la seguridad.', 21],
            ['Ricardo P.', 'escalada', 4, 'Muy buenos guías y rutas para todos los niveles. Solo recomendaría llevar más agua, hace bastante calor en la pared.', 31],
            ['Andrea G.', 'senderismo', 5, 'Reservar y pagar desde la página fue muy fácil y al día siguiente ya tenía mi confirmación.', 5],
        ];

        foreach ($resenas as [$nombre, $slug, $estrellas, $comentario, $hace]) {
            $resena = Resena::updateOrCreate(['nombre' => $nombre, 'servicio_id' => $s[$slug]], [
                'estrellas' => $estrellas,
                'comentario' => $comentario,
                'publicada' => true,
            ]);
            $resena->forceFill(['created_at' => now()->subDays($hace)])->save();
        }
    }
}
