<?php

namespace App\Http\Requests\Admin;

class UpdateActividadRequest extends StoreActividadRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('actividad'));
    }
}
