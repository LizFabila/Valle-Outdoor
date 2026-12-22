<?php

namespace App\Services;

use App\Models\FotoGaleria;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GaleriaService
{
    public function subir(UploadedFile $archivo, array $datos, ?int $autorId = null): FotoGaleria
    {
        return DB::transaction(function () use ($archivo, $datos, $autorId) {
            // La foto nueva entra en primer lugar.
            FotoGaleria::query()->increment('orden');

            return FotoGaleria::create([
                ...$datos,
                'ruta' => $archivo->store('galeria', 'public'),
                'subida_por' => $autorId,
                'orden' => 0,
            ]);
        });
    }

    public function actualizar(FotoGaleria $foto, array $datos, ?UploadedFile $archivo = null): FotoGaleria
    {
        if ($archivo) {
            $this->borrarArchivo($foto);
            $datos['ruta'] = $archivo->store('galeria', 'public');
        }

        $foto->update($datos);

        return $foto;
    }

    public function eliminar(FotoGaleria $foto): void
    {
        $this->borrarArchivo($foto);
        $foto->delete();
    }

    /** Sube (-1) o baja (+1) una posición la foto. */
    public function mover(FotoGaleria $foto, int $direccion): void
    {
        $lista = FotoGaleria::ordenadas()->get()->values();
        $i = $lista->search(fn ($f) => $f->is($foto));
        $j = $i + $direccion;

        if ($i === false || ! isset($lista[$j])) {
            return;
        }

        [$lista[$i], $lista[$j]] = [$lista[$j], $lista[$i]];

        DB::transaction(function () use ($lista) {
            $lista->each(fn (FotoGaleria $f, int $pos) => $f->update(['orden' => $pos]));
        });
    }

    private function borrarArchivo(FotoGaleria $foto): void
    {
        if (! str_starts_with($foto->ruta, 'img/')) {
            Storage::disk('public')->delete($foto->ruta);
        }
    }
}
