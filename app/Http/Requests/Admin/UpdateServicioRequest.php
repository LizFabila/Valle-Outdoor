<?php

namespace App\Http\Requests\Admin;

class UpdateServicioRequest extends StoreServicioRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('servicio'));
    }
}
