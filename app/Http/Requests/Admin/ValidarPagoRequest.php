<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ValidarPagoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('validar', $this->route('reserva'));
    }

    public function rules(): array
    {
        return [
            'accion' => ['required', Rule::in(['confirmar', 'rechazar'])],
            'motivo_rechazo_id' => ['exclude_unless:accion,rechazar', 'required', 'integer', 'exists:motivos_rechazo,id'],
        ];
    }

    public function attributes(): array
    {
        return ['motivo_rechazo_id' => 'motivo'];
    }
}
