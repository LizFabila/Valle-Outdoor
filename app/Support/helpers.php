<?php

if (! function_exists('pesos')) {
    /** 1900 -> "$1,900 MXN" */
    function pesos(float|int|string|null $monto, bool $conMoneda = true): string
    {
        $texto = '$'.number_format((float) $monto, 0, '.', ',');

        return $conMoneda ? $texto.' MXN' : $texto;
    }
}
