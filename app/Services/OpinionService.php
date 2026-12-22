<?php

namespace App\Services;

use App\Models\EstadoOpinion;
use App\Models\Opinion;
use Illuminate\Support\Collection;

class OpinionService
{
    public function publicadas(int $limite = 6): Collection
    {
        return Opinion::publicadas()->with('actividad')->take($limite)->get();
    }

    /** Promedio, total y conteo por estrellas para el resumen del inicio. */
    public function resumen(): array
    {
        $conteo = Opinion::where('estado_opinion_id', EstadoOpinion::PUBLICADA)
            ->selectRaw('calificacion, COUNT(*) as total')
            ->groupBy('calificacion')
            ->pluck('total', 'calificacion');

        $total = (int) $conteo->sum();
        $suma = $conteo->reduce(fn ($acc, $n, $estrellas) => $acc + $estrellas * $n, 0);

        return [
            'promedio' => $total ? round($suma / $total, 1) : 0,
            'total' => $total,
            'distribucion' => collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($e) => [$e => (int) ($conteo[$e] ?? 0)])->all(),
        ];
    }
}
