<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\Categoria;
use App\Models\Zona;
use App\Services\ActividadService;
use Illuminate\Database\Seeder;

/** Las cinco actividades del catálogo con sus días, horarios y requisitos. */
class ActividadSeeder extends Seeder
{
    public function run(ActividadService $servicio): void
    {
        $categorias = Categoria::pluck('id', 'slug');
        $zonas = Zona::pluck('id', 'nombre');

        // [nombre, categoría, zona, minutos, precio, cupo, días (1=lun..7=dom), horas, descripción, requisitos]
        $actividades = [
            ['Rapel', 'rapel', 'Cascada Velo de Novia', 120, 950, 8, [2, 3, 4, 5, 6, 7], ['08:00', '11:00', '15:00'],
                'Descenso en cascada con cuerda y arnés. Ideal para tu primera vez: te enseñamos todo en tierra antes de bajar.',
                ['Edad mínima 10 años', 'Ropa cómoda y tenis']],
            ['Senderismo', 'senderismo', 'Bosque de Avándaro', 120, 950, 12, [1, 2, 3, 4, 5, 6, 7], ['07:30', '10:00'],
                'Recorrido guiado por bosque y arroyos del valle, con miradores y explicación de flora local.',
                ['Condición física básica', 'Llevar agua']],
            ['Parapente', 'parapente', 'Cerro de la Torre', 90, 2290, 4, [5, 6, 7], ['09:00', '12:00'],
                'Vuelo en tándem con piloto certificado. El valle completo bajo tus pies.',
                ['Peso máximo 100 kg', 'Edad mínima 12 años', 'Sujeto a condiciones de viento']],
            ['Escalada', 'escalada', 'La Peña', 180, 1450, 6, [6, 7], ['08:00', '13:00'],
                'Escalada en roca con rutas de nivel inicial e intermedio.',
                ['Edad mínima 12 años', 'No se requiere experiencia']],
            ['Kayak', 'kayak', 'Presa de Valle de Bravo', 120, 950, 10, [3, 4, 5, 6, 7], ['09:00', '14:00'],
                'Paseo en kayak por la presa con instrucción previa en tierra.',
                ['Saber nadar es recomendable', 'Chaleco salvavidas incluido']],
        ];

        foreach ($actividades as $orden => [$nombre, $cat, $zona, $min, $precio, $cupo, $dias, $horas, $descripcion, $requisitos]) {
            if (Actividad::where('nombre', $nombre)->exists()) {
                continue;
            }
            $servicio->crear([
                'nombre' => $nombre,
                'categoria_id' => $categorias[$cat],
                'zona_id' => $zonas[$zona],
                'duracion_min' => $min,
                'precio' => $precio,
                'cupo_maximo' => $cupo,
                'descripcion' => $descripcion,
                'activa' => true,
                'orden' => $orden,
            ], $dias, $horas, $requisitos);
        }
    }
}
