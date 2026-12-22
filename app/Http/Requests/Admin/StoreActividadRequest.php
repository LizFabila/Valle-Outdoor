<?php

namespace App\Http\Requests\Admin;

use App\Models\Actividad;
use App\Services\ActividadService;
use Illuminate\Foundation\Http\FormRequest;

class StoreActividadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Actividad::class);
    }

    /** Convierte "08:00, 11:00" y el texto de requisitos en arreglos antes de validar. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'horas' => ActividadService::normalizarHoras((string) $this->input('horas_texto')),
            'requisitos' => ActividadService::normalizarRequisitos($this->input('requisitos_texto')),
            'activa' => $this->boolean('activa'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:80'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'zona_id' => ['required', 'integer', 'exists:zonas,id'],
            'duracion_min' => ['required', 'integer', 'min:15', 'max:1440'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999'],
            'cupo_maximo' => ['required', 'integer', 'min:1', 'max:200'],
            'dias' => ['required', 'array', 'min:1'],
            'dias.*' => ['integer', 'between:1,7'],
            'horas_texto' => ['required', 'string'],
            'horas' => ['required', 'array', 'min:1'],
            'horas.*' => ['date_format:H:i'],
            'descripcion' => ['required', 'string', 'max:500'],
            'requisitos' => ['array'],
            'requisitos.*' => ['string', 'max:120'],
            'imagen' => ['nullable', 'image', 'max:4096'],
            'activa' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'categoria_id' => 'categoría',
            'zona_id' => 'zona',
            'duracion_min' => 'duración',
            'cupo_maximo' => 'cupo',
            'dias' => 'días',
            'horas_texto' => 'horarios',
            'horas.*' => 'horario',
            'descripcion' => 'descripción',
            'requisitos.*' => 'requisito',
        ];
    }

    public function messages(): array
    {
        return [
            'horas.*.date_format' => 'Cada horario debe tener formato 24 h, por ejemplo 08:00.',
            'dias.required' => 'Marca al menos un día de la semana.',
        ];
    }

    /** Columnas de la tabla actividades (sin horarios, requisitos ni archivo). */
    public function datosActividad(): array
    {
        return collect($this->validated())
            ->only(['nombre', 'categoria_id', 'zona_id', 'duracion_min', 'precio', 'cupo_maximo', 'descripcion', 'activa'])
            ->all();
    }
}
