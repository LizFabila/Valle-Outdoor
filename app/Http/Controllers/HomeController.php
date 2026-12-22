<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\FotoGaleria;
use App\Services\OpinionService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(OpinionService $opiniones): View
    {
        $fotos = FotoGaleria::visibles()->ordenadas()->with('categoria')->get();

        return view('home.index', [
            'actividades' => Actividad::activas()->with('categoria')->get(),
            'opiniones' => $opiniones->publicadas(),
            'resumenOpiniones' => $opiniones->resumen(),
            'fotos' => $fotos,
            'categoriasGaleria' => $fotos->pluck('categoria_nombre')->unique()->values(),
        ]);
    }
}
