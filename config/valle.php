<?php

/*
| Datos propios del negocio. Se leen con config('valle.banco.clabe').
| Los valores reales van en el archivo .env, nunca en el código.
*/
return [
    'banco' => [
        'nombre' => env('VALLE_BANCO', 'BBVA (dato simulado)'),
        'titular' => env('VALLE_TITULAR', 'Valle Outdoor'),
        'clabe' => env('VALLE_CLABE', '0123 4567 8901 2345 67'),
    ],
];
