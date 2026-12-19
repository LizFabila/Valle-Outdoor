<?php

namespace App\Http\Requests\Reservas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $servicio = $this->route('servicio');

        return [
            'fecha' => ['required', 'date', 'after:today'],
            'horario' => ['required', Rule::in($servicio->horarios)],
            'personas' => ['required', 'integer', 'min:1', 'max:'.$servicio->cupo],
            'nombre' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'email', 'max:150'],
            'telefono' => ['required', 'regex:/^[0-9 ]{10,14}$/'],
        ];
    }

    public function attributes(): array
    {
        return ['nombre' => 'nombre completo', 'telefono' => 'teléfono'];
    }

    public function messages(): array
    {
        return [
            'fecha.after' => 'Las reservas se hacen al menos con un día de anticipación.',
            'telefono.regex' => 'Escribe un teléfono de 10 dígitos.',
        ];
    }
}
