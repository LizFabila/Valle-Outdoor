<?php

namespace App\Services;

use App\Enums\EstadoReserva;
use App\Models\EstadoPago;
use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Números del panel de administración. Todo se calcula a partir de reservas y pagos:
 * no hay tablas de resumen que se puedan desincronizar.
 */
class PanelService
{
    /** Indicadores de la parte superior del panel y de la lista de reservas. */
    public function indicadores(): array
    {
        $inicioMes = now()->startOfMonth();
        $finMes = now()->endOfMonth();

        $confirmadasMes = Reserva::enEstado(EstadoReserva::Confirmada)->whereBetween('fecha', [$inicioMes, $finMes]);

        return [
            'por_validar' => Reserva::enEstado(EstadoReserva::PendienteValidacion)->count(),
            'sin_comprobante' => Reserva::enEstado(EstadoReserva::PendientePago)->count(),
            'confirmadas' => Reserva::enEstado(EstadoReserva::Confirmada)->count(),
            // Dinero de comprobantes aprobados (lo que ya entró a la cuenta).
            'ingresos' => (float) Pago::where('estado_pago_id', EstadoPago::APROBADO)->sum('monto'),
            'ingresos_mes' => (float) Pago::where('estado_pago_id', EstadoPago::APROBADO)
                ->whereBetween('revisado_en', [$inicioMes, $finMes])->sum('monto'),
            'ingresos_mes_anterior' => (float) Pago::where('estado_pago_id', EstadoPago::APROBADO)
                ->whereBetween('revisado_en', [$inicioMes->copy()->subMonth(), $inicioMes->copy()->subSecond()])->sum('monto'),
            'solicitudes_mes' => Reserva::whereBetween('created_at', [$inicioMes, $finMes])->count(),
            'personas_mes' => (int) (clone $confirmadasMes)->sum('cantidad_personas'),
            'salidas_semana' => Reserva::enEstado(EstadoReserva::Confirmada)
                ->whereBetween('fecha', [today(), today()->addDays(6)])->count(),
        ];
    }

    /**
     * Actividades con más solicitudes (cualquier reserva que no fue cancelada).
     * Devuelve nombre, solicitudes, personas y porcentaje sobre el total.
     */
    public function actividadesMasSolicitadas(int $limite = 5): Collection
    {
        $filas = DB::table('reservas')
            ->join('horarios', 'horarios.id', '=', 'reservas.horario_id')
            ->join('actividades', 'actividades.id', '=', 'horarios.actividad_id')
            ->whereNull('reservas.cancelada_en')
            ->leftJoin('categorias', 'categorias.id', '=', 'actividades.categoria_id')
            ->groupBy('actividades.id', 'actividades.nombre', 'categorias.slug')
            ->selectRaw('actividades.nombre, categorias.slug as categoria, COUNT(*) as solicitudes, SUM(reservas.cantidad_personas) as personas')
            ->orderByDesc('solicitudes')
            ->limit($limite)
            ->get();

        $total = max(1, (int) DB::table('reservas')->whereNull('cancelada_en')->count());

        return $filas->map(fn ($f) => [
            'nombre' => $f->nombre,
            'categoria' => $f->categoria,
            'solicitudes' => (int) $f->solicitudes,
            'personas' => (int) $f->personas,
            'porcentaje' => (int) round($f->solicitudes * 100 / $total),
        ]);
    }

    /** Ingresos aprobados y número de solicitudes de los últimos N meses. */
    public function ingresosPorMes(int $meses = 6): Collection
    {
        $desde = now()->startOfMonth()->subMonths($meses - 1);

        $pagos = Pago::where('estado_pago_id', EstadoPago::APROBADO)
            ->where('revisado_en', '>=', $desde)
            ->get(['monto', 'revisado_en'])
            ->groupBy(fn ($p) => $p->revisado_en->format('Y-m'));

        $solicitudes = Reserva::where('created_at', '>=', $desde)
            ->get(['created_at'])
            ->groupBy(fn ($r) => $r->created_at->format('Y-m'));

        return collect(range(0, $meses - 1))->map(function ($i) use ($desde, $pagos, $solicitudes) {
            $mes = $desde->copy()->addMonths($i);
            $clave = $mes->format('Y-m');

            return [
                'mes' => rtrim(ucfirst($mes->translatedFormat('M')), '.'),
                'anio' => $mes->year,
                'ingresos' => (float) ($pagos[$clave] ?? collect())->sum('monto'),
                'solicitudes' => ($solicitudes[$clave] ?? collect())->count(),
                'actual' => $mes->isSameMonth(now()),
            ];
        });
    }

    /** Cuántas reservas hay en cada estado (para la gráfica de dona). */
    public function reservasPorEstado(): Collection
    {
        return collect(EstadoReserva::cases())
            ->map(fn (EstadoReserva $e) => [
                'estado' => $e,
                'etiqueta' => $e->etiqueta(),
                'total' => Reserva::enEstado($e)->count(),
            ])
            ->filter(fn ($f) => $f['total'] > 0)
            ->values();
    }

    /**
     * Calendario de un mes: semanas de lunes a domingo; cada día trae sus salidas
     * (actividad + hora) con personas confirmadas, pendientes y el cupo.
     */
    public function calendario(Carbon $mes): array
    {
        $inicio = $mes->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $fin = $mes->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $reservas = Reserva::query()
            ->with(['horario.actividad.categoria', 'ultimoPago'])
            ->whereBetween('fecha', [$inicio->toDateString(), $fin->toDateString()])
            ->ocupanCupo()
            ->get();

        $porDia = $reservas->groupBy(fn (Reserva $r) => $r->fecha->toDateString());

        $semanas = [];
        for ($dia = $inicio->copy(); $dia->lte($fin); $dia->addDay()) {
            $delDia = $porDia[$dia->toDateString()] ?? collect();

            $salidas = $delDia->groupBy('horario_id')->map(function (Collection $grupo) {
                $horario = $grupo->first()->horario;
                $confirmadas = $grupo->filter(fn ($r) => $r->estado === EstadoReserva::Confirmada);

                return [
                    'actividad' => $horario->actividad->nombre,
                    'categoria' => $horario->actividad->categoria?->slug,
                    'hora' => $horario->hora,
                    'confirmadas' => (int) $confirmadas->sum('cantidad_personas'),
                    'pendientes' => (int) $grupo->sum('cantidad_personas') - (int) $confirmadas->sum('cantidad_personas'),
                    'reservas' => $grupo->count(),
                    'cupo' => $horario->actividad->cupo_maximo,
                    'folios' => $grupo->pluck('folio')->all(),
                ];
            })->sortBy('hora')->values();

            $semanas[intdiv($inicio->diffInDays($dia), 7)][] = [
                'fecha' => $dia->copy(),
                'del_mes' => $dia->isSameMonth($mes),
                'hoy' => $dia->isToday(),
                'pasado' => $dia->lt(today()),
                'salidas' => $salidas,
                'personas' => $salidas->sum(fn ($s) => $s['confirmadas'] + $s['pendientes']),
            ];
        }

        $delMes = collect($semanas)->flatten(1)->where('del_mes', true);

        return [
            'semanas' => $semanas,
            'total_salidas' => $delMes->sum(fn ($d) => $d['salidas']->count()),
            'total_personas' => $delMes->sum('personas'),
            'anterior' => $mes->copy()->subMonth()->format('Y-m'),
            'siguiente' => $mes->copy()->addMonth()->format('Y-m'),
            'dias_con_salidas' => $porDia->keys()->filter(fn ($f) => Carbon::parse($f)->isSameMonth($mes))->count(),
        ];
    }

    /** Próximas salidas confirmadas, para preparar guías y equipo. */
    public function proximasSalidas(int $limite = 6): Collection
    {
        return Reserva::conDetalle()
            ->enEstado(EstadoReserva::Confirmada)
            ->whereDate('fecha', '>=', today())
            ->orderBy('fecha')
            ->take($limite)
            ->get()
            ->sortBy(fn ($r) => $r->fecha->toDateString().' '.$r->hora)
            ->values();
    }
}
