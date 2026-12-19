<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['Rapel', 'rapel', '2 h', 950, 8, ['08:00', '11:00', '15:00'], 'Descenso en cascada con cuerda y arnés. Ideal para tu primera vez: te enseñamos todo en tierra antes de bajar.', 'Edad mínima 10 años. Ropa cómoda y tenis.'],
            ['Senderismo', 'senderismo', '2 h', 950, 12, ['07:30', '10:00'], 'Recorrido guiado por bosque y arroyos del valle, con miradores y explicación de flora local.', 'Condición física básica. Llevar agua.'],
            ['Parapente', 'parapente', '1 h 30 min', 2290, 4, ['09:00', '12:00'], 'Vuelo en tándem con piloto certificado. El valle completo bajo tus pies.', 'Peso máximo 100 kg. Edad mínima 12 años. Sujeto a viento.'],
            ['Escalada', 'escalada', '3 h', 1450, 6, ['08:00', '13:00'], 'Escalada en roca con rutas de nivel inicial e intermedio.', 'Edad mínima 12 años. No se requiere experiencia.'],
            ['Kayak', 'kayak', '2 h', 950, 10, ['09:00', '14:00'], 'Paseo en kayak por la presa con instrucción previa en tierra.', 'Saber nadar es recomendable. Chaleco incluido.'],
        ];

        foreach ($servicios as $orden => [$nombre, $categoria, $duracion, $precio, $cupo, $horarios, $descripcion, $requisitos]) {
            Servicio::updateOrCreate(['slug' => $categoria], compact('nombre', 'categoria', 'duracion', 'precio', 'cupo', 'horarios', 'descripcion', 'requisitos', 'orden') + ['activo' => true]);
        }
    }
}
