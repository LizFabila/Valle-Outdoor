<?php

namespace App\Services;

use App\Exceptions\ActividadConReservasException;
use App\Models\Actividad;
use App\Models\Requisito;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Alta, cambios y baja de actividades con sus horarios y requisitos. */
class ActividadService
{
    public function crear(array $datos, array $dias, array $horas, array $requisitos, ?UploadedFile $imagen = null): Actividad
    {
        return DB::transaction(function () use ($datos, $dias, $horas, $requisitos, $imagen) {
            $datos['slug'] = $this->slugUnico($datos['nombre']);
            $datos['imagen'] = $imagen?->store('actividades', 'public');

            $actividad = Actividad::create($datos);
            $this->sincronizarHorarios($actividad, $dias, $horas);
            $this->sincronizarRequisitos($actividad, $requisitos);

            return $actividad;
        });
    }

    public function actualizar(Actividad $actividad, array $datos, array $dias, array $horas, array $requisitos, ?UploadedFile $imagen = null): Actividad
    {
        return DB::transaction(function () use ($actividad, $datos, $dias, $horas, $requisitos, $imagen) {
            if ($datos['nombre'] !== $actividad->nombre) {
                $datos['slug'] = $this->slugUnico($datos['nombre'], $actividad->id);
            }

            if ($imagen) {
                $this->borrarImagenSubida($actividad);
                $datos['imagen'] = $imagen->store('actividades', 'public');
            }

            $actividad->update($datos);
            $this->sincronizarHorarios($actividad, $dias, $horas);
            $this->sincronizarRequisitos($actividad, $requisitos);

            return $actividad;
        });
    }

    /** @throws ActividadConReservasException */
    public function eliminar(Actividad $actividad): void
    {
        if ($actividad->reservas()->exists()) {
            throw new ActividadConReservasException;
        }

        $this->borrarImagenSubida($actividad);
        $actividad->delete();
    }

    /**
     * Una fila de "horarios" por cada día × hora.
     * Las salidas que ya tienen reservas no se borran: se desactivan.
     */
    private function sincronizarHorarios(Actividad $actividad, array $dias, array $horas): void
    {
        $deseados = collect($dias)->crossJoin($horas)->map(fn ($p) => $p[0].'|'.$p[1]);

        foreach ($actividad->horarios()->get() as $h) {
            $clave = $h->dia_semana_id.'|'.$h->hora;
            if ($deseados->contains($clave)) {
                $h->update(['activo' => true]);
                $deseados = $deseados->reject(fn ($d) => $d === $clave);
            } elseif ($h->reservas()->exists()) {
                $h->update(['activo' => false]);
            } else {
                $h->delete();
            }
        }

        foreach ($deseados as $clave) {
            [$dia, $hora] = explode('|', $clave);
            $actividad->horarios()->create(['dia_semana_id' => $dia, 'hora_inicio' => $hora, 'activo' => true]);
        }
    }

    /** Cada línea es un requisito; los repetidos entre actividades se reutilizan. */
    private function sincronizarRequisitos(Actividad $actividad, array $lineas): void
    {
        $ids = collect($lineas)
            ->map(fn ($l) => Requisito::firstOrCreate(['descripcion' => $l])->id);

        $actividad->requisitos()->sync($ids);
    }

    /** "08:00, 11:00" -> ["08:00","11:00"] ordenados y sin repetir. */
    public static function normalizarHoras(string $texto): array
    {
        return collect(explode(',', $texto))->map(fn ($h) => trim($h))->filter()->unique()->sort()->values()->all();
    }

    /** Texto con un requisito por línea -> arreglo limpio. */
    public static function normalizarRequisitos(?string $texto): array
    {
        return collect(preg_split('/\r?\n/', (string) $texto))
            ->map(fn ($l) => rtrim(trim($l), '.'))->filter()->unique()->values()->all();
    }

    private function borrarImagenSubida(Actividad $actividad): void
    {
        if ($actividad->imagen && ! str_starts_with($actividad->imagen, 'img/')) {
            Storage::disk('public')->delete($actividad->imagen);
        }
    }

    private function slugUnico(string $nombre, ?int $ignorarId = null): string
    {
        $base = Str::slug($nombre);
        $slug = $base;
        $i = 2;

        while (Actividad::where('slug', $slug)->when($ignorarId, fn ($q) => $q->whereKeyNot($ignorarId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
