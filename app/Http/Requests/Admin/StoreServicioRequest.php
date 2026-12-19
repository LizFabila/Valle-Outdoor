<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoriaActividad;
use App\Models\Servicio;
use App\Services\ServicioService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Servicio::class);
    }

    /** Convierte "08:00, 11:00" en arreglo y el checkbox en booleano antes de validar. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'horarios' => ServicioService::normalizarHorarios((string) $this->input('horarios_texto')),
            'activo' => $this->boolean('activo'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:80'],
            'categoria' => ['required', Rule::enum(CategoriaActividad::class)],
            'duracion' => ['required', 'string', 'max:30'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999'],
            'cupo' => ['required', 'integer', 'min:1', 'max:200'],
            'horarios_texto' => ['required', 'string'],
            'horarios' => ['required', 'array', 'min:1'],
            'horarios.*' => ['date_format:H:i'],
            'descripcion' => ['required', 'string', 'max:500'],
            'requisitos' => ['nullable', 'string', 'max:255'],
            'imagen' => ['nullable', 'image', 'max:4096'],
            'activo' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'horarios_texto' => 'horarios',
            'horarios.*' => 'horario',
            'descripcion' => 'descripción',
            'duracion' => 'duración',
            'categoria' => 'categoría',
        ];
    }

    public function messages(): array
    {
        return ['horarios.*.date_format' => 'Cada horario debe tener formato 24 h, por ejemplo 08:00.'];
    }

    /** Datos listos para el Service (sin el texto auxiliar ni el archivo). */
    public function datosServicio(): array
    {
        return collect($this->validated())->except(['horarios_texto', 'imagen'])->all();
    }
}
