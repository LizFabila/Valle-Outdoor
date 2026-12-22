<?php

namespace App\Http\Requests\Admin;

use App\Models\Zona;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Alta y edición de zonas (el mismo formulario sirve para las dos). */
class ZonaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $zona = $this->route('zona');

        return $zona ? $this->user()->can('update', $zona) : $this->user()->can('create', Zona::class);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:80', Rule::unique('zonas', 'nombre')->ignore($this->route('zona'))],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['descripcion' => 'descripción'];
    }

    public function messages(): array
    {
        return ['nombre.unique' => 'Ya existe una zona con ese nombre.'];
    }
}
