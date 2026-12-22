<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\EstadoOpinion;
use App\Models\Opinion;
use Illuminate\Database\Seeder;

/** Opiniones de ejemplo: la mayoría publicadas y un par esperando moderación. */
class OpinionSeeder extends Seeder
{
    public function run(): void
    {
        $a = Actividad::pluck('id', 'slug');

        $opiniones = [
            ['Mariana R.', 'mariana@correo.com', 'kayak', 5, 'El amanecer en la presa fue increíble. El guía nos explicó todo con mucha paciencia antes de meternos al agua.', 30, EstadoOpinion::PUBLICADA],
            ['Lucía H.', 'lucia@correo.com', 'senderismo', 5, 'Ruta tranquila y una vista preciosa del valle. Ideal si vas con niños o es tu primera vez.', 28, EstadoOpinion::PUBLICADA],
            ['Diego M.', 'diego@correo.com', 'parapente', 5, 'Tenía miedo de las alturas y el piloto me dio toda la confianza. Lo volvería a hacer mañana.', 14, EstadoOpinion::PUBLICADA],
            ['Fernanda T.', 'fernanda@correo.com', 'rapel', 5, 'Bajar junto a la cascada fue lo mejor del viaje. Revisaron el equipo varias veces, se nota que cuidan la seguridad.', 21, EstadoOpinion::PUBLICADA],
            ['Ricardo P.', 'ricardo@correo.com', 'escalada', 4, 'Muy buenos guías y rutas para todos los niveles. Solo recomendaría llevar más agua, hace bastante calor en la pared.', 31, EstadoOpinion::PUBLICADA],
            ['Andrea G.', 'andrea@correo.com', 'senderismo', 5, 'Reservar y pagar desde la página fue muy fácil y al día siguiente ya tenía mi confirmación.', 5, EstadoOpinion::PUBLICADA],
            ['Emilio N.', 'emilio@correo.com', 'kayak', 4, 'Muy bonito el recorrido, aunque el punto de encuentro costó un poco encontrarlo.', 2, EstadoOpinion::EN_REVISION],
            ['Camila O.', 'camila@correo.com', 'rapel', 5, 'Fuimos en grupo de amigas y todas bajamos sin problema. ¡Súper recomendable!', 1, EstadoOpinion::EN_REVISION],
        ];

        foreach ($opiniones as [$nombre, $email, $slug, $calificacion, $comentario, $hace, $estado]) {
            $opinion = Opinion::updateOrCreate(['nombre' => $nombre, 'actividad_id' => $a[$slug]], [
                'email' => $email,
                'calificacion' => $calificacion,
                'comentario' => $comentario,
                'estado_opinion_id' => $estado,
            ]);
            $opinion->forceFill(['created_at' => now()->subDays($hace)])->save();
        }
    }
}
