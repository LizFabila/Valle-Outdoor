<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Las imágenes pueden venir de public/img (las que trae la plantilla)
 * o del disco "public" (las que sube el administrador).
 */
trait TieneImagen
{
    protected function urlDeImagen(?string $ruta): ?string
    {
        if (! $ruta) {
            return null;
        }

        return str_starts_with($ruta, 'img/')
            ? asset($ruta)
            : Storage::disk('public')->url($ruta);
    }
}
