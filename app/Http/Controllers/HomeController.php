<?php

namespace App\Http\Controllers;

use App\Models\FotoGaleria;
use App\Models\Servicio;
use App\Services\ResenaService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(ResenaService $resenas): View
    {
        $fotos = FotoGaleria::visibles()->ordenadas()->get();

        return view('home.index', [
            'servicios' => Servicio::activos()->get(),
            'resenas' => $resenas->publicadas(),
            'resumenResenas' => $resenas->resumen(),
            'fotos' => $fotos,
            'categoriasGaleria' => $fotos->pluck('categoria')->unique()->values(),
        ]);
    }
}
