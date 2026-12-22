<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\EstadoPago;
use App\Models\Horario;
use App\Models\MotivoRechazo;
use App\Models\Pago;
use App\Models\Reserva;
use App\Models\Rol;
use App\Models\User;
use App\Services\ReservaService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Reservas de ejemplo:
 *  1) Cinco casos fijos (VO-1001 a VO-1005), uno por estado, para probar la validación.
 *  2) Historial de ~5 meses y próximas semanas para que el panel tenga gráficas y calendario.
 * Se generan con semilla fija: siempre salen los mismos datos.
 */
class ReservaSeeder extends Seeder
{
    /** Personas ya apartadas por horario y fecha, para no rebasar el cupo. */
    private array $ocupado = [];

    public function run(): void
    {
        mt_srand(2026);
        $disco = Storage::disk(ReservaService::DISCO_COMPROBANTES);
        foreach (range(1, 4) as $n) {
            $disco->put("comprobantes/comprobante_vo100{$n}.png", file_get_contents(database_path("seeders/archivos/comprobante_vo100{$n}.png")));
        }

        $admin = User::where('rol_id', Rol::ADMINISTRADOR)->value('id');
        $motivos = MotivoRechazo::pluck('id')->all();
        $clientes = User::where('rol_id', Rol::CLIENTE)->pluck('id', 'email');
        $actividades = Actividad::with('horarios')->get()->keyBy('slug');

        // ---------- 1) Casos fijos ----------
        $fijos = [
            ['escalada', '08:00', 2, 'luis@correo.com', 'aprobado', 1],
            ['senderismo', '07:30', 1, 'sofia@correo.com', 'rechazado', 2],
            ['parapente', '09:00', 2, 'mariana@correo.com', 'en_revision', 3],
            ['rapel', '11:00', 4, 'jorge@correo.com', 'en_revision', 4],
            ['kayak', '09:00', 3, 'ana@correo.com', null, null],
        ];
        foreach ($fijos as $i => [$slug, $hora, $personas, $correo, $pago, $archivo]) {
            $actividad = $actividades[$slug];
            [$horario, $fecha] = $this->proximaSalida($actividad, $hora, today()->addDays(1 + $i));
            $reserva = $this->crearReserva($horario, $actividad, $fecha, $personas, $clientes[$correo], now()->subHours(6 - $i));
            if ($pago) {
                $this->crearPago($reserva, $pago, $archivo, $admin, $pago === 'rechazado' ? $motivos[0] : null, now()->subHours(3));
            }
        }

        // ---------- 2) Historial y próximas semanas ----------
        // Popularidad relativa: kayak y senderismo se piden más que parapente.
        $peso = ['kayak' => 5, 'senderismo' => 5, 'rapel' => 4, 'escalada' => 2, 'parapente' => 2];
        $bolsa = collect($peso)->flatMap(fn ($n, $slug) => array_fill(0, $n, $slug))->all();
        $idsClientes = $clientes->values()->all();

        $desde = today()->subMonths(5)->startOfMonth();
        $hasta = today()->addWeeks(6);

        for ($dia = $desde->copy(); $dia->lte($hasta); $dia->addDay()) {
            $finDeSemana = $dia->isoWeekday() >= 6;
            $cuantas = mt_rand(0, $finDeSemana ? 5 : 2);
            // Diciembre y verano: temporada alta.
            if (in_array($dia->month, [7, 8, 12], true)) {
                $cuantas += mt_rand(0, 2);
            }
            // Lo lejano en el futuro tiene menos reservas todavía.
            if ($dia->gt(today()->addWeeks(2))) {
                $cuantas = intdiv($cuantas, 2);
            }

            for ($k = 0; $k < $cuantas; $k++) {
                $actividad = $actividades[$bolsa[array_rand($bolsa)]];
                $opciones = $actividad->horarios->where('dia_semana_id', $dia->isoWeekday())->values();
                if ($opciones->isEmpty()) {
                    continue;
                }
                $horario = $opciones[mt_rand(0, $opciones->count() - 1)];
                $personas = mt_rand(1, min(5, $actividad->cupo_maximo));
                $libres = $actividad->cupo_maximo - ($this->ocupado[$horario->id][$dia->toDateString()] ?? 0);
                if ($personas > $libres) {
                    continue;
                }

                $creada = $dia->copy()->subDays(mt_rand(1, 18))->setTime(mt_rand(8, 21), mt_rand(0, 59));
                if ($creada->gt(now())) {
                    $creada = now()->subHours(mt_rand(1, 20));
                }

                $reserva = $this->crearReserva($horario, $actividad, $dia->copy(), $personas, $idsClientes[array_rand($idsClientes)], $creada);
                $this->darEstado($reserva, $dia, $creada, $admin, $motivos);
            }
        }
    }

    /** Decide qué pasó con la reserva según si la salida ya pasó o no. */
    private function darEstado(Reserva $reserva, Carbon $dia, Carbon $creada, int $admin, array $motivos): void
    {
        $suerte = mt_rand(1, 100);
        $subido = $creada->copy()->addHours(mt_rand(1, 20));
        $revisado = $subido->copy()->addHours(mt_rand(1, 10));

        if ($dia->lt(today())) {
            // Pasado: casi todo confirmado, algunas vencidas, rechazadas o canceladas.
            match (true) {
                $suerte <= 80 => $this->crearPago($reserva, 'aprobado', mt_rand(1, 4), $admin, null, $subido, $revisado),
                $suerte <= 88 => null, // apartado vencido: nunca subió comprobante
                $suerte <= 94 => $this->crearPago($reserva, 'rechazado', mt_rand(1, 4), $admin, $motivos[array_rand($motivos)], $subido, $revisado),
                default => $reserva->update(['cancelada_en' => $creada->copy()->addDay()]),
            };
            if ($suerte > 80 && $suerte <= 88) {
                $this->liberar($reserva);
            }

            return;
        }

        // Próximas: confirmadas, por validar o apartadas esperando pago.
        if ($suerte <= 62) {
            $this->crearPago($reserva, 'aprobado', mt_rand(1, 4), $admin, null, $subido->min(now()->subHours(2)), $revisado->min(now()->subHour()));
        } elseif ($suerte <= 74 && $creada->gt(now()->subDays(2))) {
            $this->crearPago($reserva, 'en_revision', mt_rand(1, 4), $admin, null, $subido->min(now()->subMinutes(30)));
        } elseif ($creada->gt(now()->subHours(ReservaService::HORAS_APARTADO))) {
            // Sigue apartada sin comprobante.
        } else {
            $this->crearPago($reserva, 'aprobado', mt_rand(1, 4), $admin, null, $subido->min(now()->subHours(2)), $revisado->min(now()->subHour()));
        }
    }

    private function crearReserva(Horario $horario, Actividad $actividad, Carbon $fecha, int $personas, int $cliente, Carbon $creada): Reserva
    {
        $reserva = new Reserva([
            'usuario_id' => $cliente,
            'horario_id' => $horario->id,
            'fecha' => $fecha->toDateString(),
            'cantidad_personas' => $personas,
            'precio_unitario' => $actividad->precio,
            'apartado_hasta' => $creada->copy()->addHours(ReservaService::HORAS_APARTADO),
        ]);
        $reserva->created_at = $creada;
        $reserva->updated_at = $creada;
        $reserva->save();
        $reserva->update(['folio' => 'VO-'.(1000 + $reserva->id)]);

        $this->ocupado[$horario->id][$fecha->toDateString()] = ($this->ocupado[$horario->id][$fecha->toDateString()] ?? 0) + $personas;

        return $reserva;
    }

    private function crearPago(Reserva $reserva, string $estado, int $archivo, int $admin, ?int $motivo, Carbon $subido, ?Carbon $revisado = null): void
    {
        $estadoId = ['en_revision' => EstadoPago::EN_REVISION, 'aprobado' => EstadoPago::APROBADO, 'rechazado' => EstadoPago::RECHAZADO][$estado];

        $pago = new Pago([
            'reserva_id' => $reserva->id,
            'monto' => $reserva->total,
            'comprobante_ruta' => "comprobantes/comprobante_vo100{$archivo}.png",
            'comprobante_nombre' => "comprobante_{$reserva->folio}.png",
            'estado_pago_id' => $estadoId,
            'motivo_rechazo_id' => $motivo,
            'revisado_por' => $estadoId === EstadoPago::EN_REVISION ? null : $admin,
            'revisado_en' => $estadoId === EstadoPago::EN_REVISION ? null : ($revisado ?? now()),
        ]);
        $pago->created_at = $subido;
        $pago->updated_at = $revisado ?? $subido;
        $pago->save();

        if ($estadoId === EstadoPago::RECHAZADO) {
            $this->liberar($reserva);
        }
    }

    private function liberar(Reserva $reserva): void
    {
        $this->ocupado[$reserva->horario_id][$reserva->fecha->toDateString()] -= $reserva->cantidad_personas;
    }

    /** Primer día desde $desde en que la actividad sale a esa hora. */
    private function proximaSalida(Actividad $actividad, string $hora, Carbon $desde): array
    {
        for ($d = $desde->copy(); ; $d->addDay()) {
            $h = $actividad->horarios->first(fn ($x) => $x->dia_semana_id === $d->isoWeekday() && $x->hora === $hora);
            if ($h) {
                return [$h, $d];
            }
        }
    }
}
