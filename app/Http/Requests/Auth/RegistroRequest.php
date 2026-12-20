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

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'telefono' => ['required', 'regex:/^[0-9 ]{10,14}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nombre completo', 'email' => 'correo', 'telefono' => 'teléfono', 'password' => 'contraseña'];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Ya existe una cuenta con este correo. Inicia sesión.',
            'telefono.regex' => 'Escribe un teléfono de 10 dígitos.',
        ];
    }
}
