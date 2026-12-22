<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Quita espacios del teléfono antes de validarlo: "722 123 4567" -> "7221234567". */
    protected function prepareForValidation(): void
    {
        $this->merge(['telefono' => preg_replace('/\D/', '', (string) $this->input('telefono'))]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60'],
            'apellido_paterno' => ['required', 'string', 'max:60'],
            'apellido_materno' => ['nullable', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:120', 'unique:usuarios,email'],
            'telefono' => ['required', 'digits:10'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return [
            'apellido_paterno' => 'apellido paterno',
            'apellido_materno' => 'apellido materno',
            'email' => 'correo',
            'telefono' => 'teléfono',
            'password' => 'contraseña',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Ya existe una cuenta con este correo. Inicia sesión.',
            'telefono.digits' => 'Escribe un teléfono de 10 dígitos.',
        ];
    }
}
