<?php

namespace App\Services;

use App\Models\Resena;
use Illuminate\Support\Collection;

class ResenaService
{
    public function publicadas(int $limite = 6): Collection
    {
        return Resena::publicadas()->with('servicio')->take($limite)->get();
    }

    /** Promedio, total y conteo por estrellas para el resumen del inicio. */
    public function resumen(): array
    {
        $conteo = Resena::where('estado', \App\Enums\EstadoResena::Publicada->value)
            ->selectRaw('estrellas, COUNT(*) as total')
            ->groupBy('estrellas')
            ->pluck('total', 'estrellas');

        $total = (int) $conteo->sum();
        $suma = $conteo->reduce(fn ($acc, $n, $estrellas) => $acc + $estrellas * $n, 0);

        return [
            'promedio' => $total ? round($suma / $total, 1) : 0,
            'total' => $total,
            'distribucion' => collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($e) => [$e => (int) ($conteo[$e] ?? 0)])->all(),
        ];
    }
}
