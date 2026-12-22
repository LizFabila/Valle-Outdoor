<?php

namespace App\Http\Requests\Admin;

use App\Models\FotoGaleria;
use Illuminate\Foundation\Http\FormRequest;

class StoreFotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', FotoGaleria::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['visible' => $this->boolean('visible')]);
    }

    public function rules(): array
    {
        return [
            'foto' => ['required', 'image', 'max:4096'],
            'descripcion' => ['required', 'string', 'max:70'],
            // Vacío = "El equipo" (fotos que no son de una actividad).
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'visible' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['descripcion' => 'descripción', 'categoria_id' => 'actividad'];
    }

    public function datosFoto(): array
    {
        return collect($this->validated())->except('foto')->all();
    }
}
