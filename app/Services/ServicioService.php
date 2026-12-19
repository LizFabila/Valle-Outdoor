<?php

namespace App\Services;

use App\Exceptions\ServicioConReservasException;
use App\Models\Servicio;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServicioService
{
    public function crear(array $datos, ?UploadedFile $imagen = null): Servicio
    {
        $datos['slug'] = $this->slugUnico($datos['nombre']);
        $datos['imagen'] = $imagen?->store('servicios', 'public');

        return Servicio::create($datos);
    }

    public function actualizar(Servicio $servicio, array $datos, ?UploadedFile $imagen = null): Servicio
    {
        if ($datos['nombre'] !== $servicio->nombre) {
            $datos['slug'] = $this->slugUnico($datos['nombre'], $servicio->id);
        }

        if ($imagen) {
            $this->borrarImagenSubida($servicio);
            $datos['imagen'] = $imagen->store('servicios', 'public');
        }

        $servicio->update($datos);

        return $servicio;
    }

    /** @throws ServicioConReservasException */
    public function eliminar(Servicio $servicio): void
    {
        if ($servicio->tieneReservasActivas()) {
            throw new ServicioConReservasException;
        }

        $this->borrarImagenSubida($servicio);
        $servicio->delete();
    }

    /** "08:00, 11:00" -> ["08:00","11:00"] ordenados y sin repetir. */
    public static function normalizarHorarios(string $texto): array
    {
        return collect(explode(',', $texto))
            ->map(fn ($h) => trim($h))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    private function borrarImagenSubida(Servicio $servicio): void
    {
        if ($servicio->imagen && ! str_starts_with($servicio->imagen, 'img/')) {
            Storage::disk('public')->delete($servicio->imagen);
        }
    }

    private function slugUnico(string $nombre, ?int $ignorarId = null): string
    {
        $base = Str::slug($nombre);
        $slug = $base;
        $i = 2;

        while (Servicio::where('slug', $slug)->when($ignorarId, fn ($q) => $q->whereKeyNot($ignorarId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
