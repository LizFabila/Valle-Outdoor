<?php

namespace Database\Seeders;

use App\Enums\EstadoReserva;
use App\Models\Reserva;
use App\Models\Servicio;
use App\Models\User;
use App\Services\ReservaService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Reservas de ejemplo en cada estado para probar el panel. */
class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        $s = Servicio::pluck('id', 'slug');
        $disco = Storage::disk(ReservaService::DISCO_COMPROBANTES);

        $ejemplos = [
            ['escalada', 1, '08:00', 2, 2900, 'Luis Pérez', 'luis@correo.com', EstadoReserva::Confirmada, 'comprobante_vo1001'],
            ['senderismo', 2, '07:30', 1, 950, 'Sofía Díaz', 'sofia@correo.com', EstadoReserva::Rechazada, 'comprobante_vo1002'],
            ['parapente', 3, '09:00', 2, 4580, 'Mariana López', 'mariana@correo.com', EstadoReserva::PendienteValidacion, 'comprobante_vo1003'],
            ['rapel', 5, '11:00', 4, 3800, 'Jorge Castañeda', 'jorge@correo.com', EstadoReserva::PendienteValidacion, 'comprobante_vo1004'],
            ['kayak', 6, '09:00', 3, 2850, 'Ana Ruiz', 'ana@correo.com', EstadoReserva::PendientePago, null],
        ];

        foreach ($ejemplos as $i => [$slug, $dias, $hora, $personas, $total, $nombre, $correo, $estado, $archivo]) {
            $ruta = null;
            if ($archivo) {
                $ruta = "comprobantes/{$archivo}.png";
                $disco->put($ruta, file_get_contents(database_path("seeders/archivos/{$archivo}.png")));
            }

            Reserva::updateOrCreate(['folio' => 'VO-'.(1001 + $i)], [
                'servicio_id' => $s[$slug],
                'user_id' => User::where('email', $correo)->value('id'),
                'fecha' => now()->addDays($dias)->toDateString(),
                'horario' => $hora,
                'personas' => $personas,
                'total' => $total,
                'nombre' => $nombre,
                'correo' => $correo,
                'telefono' => '722'.str_pad((string) (1234567 + $i), 7, '0', STR_PAD_LEFT),
                'estado' => $estado,
                'comprobante_ruta' => $ruta,
                'comprobante_nombre' => $archivo ? "{$archivo}.png" : null,
                'motivo_rechazo' => $estado === EstadoReserva::Rechazada ? ReservaService::MOTIVOS_RECHAZO[0] : null,
                'apartado_hasta' => now()->addHours(ReservaService::HORAS_APARTADO),
            ]);
        }
    }
}
