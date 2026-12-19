<?php

namespace App\Http\Requests\Admin;

use App\Services\ReservaService;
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
            'motivo' => ['exclude_unless:accion,rechazar', 'required', Rule::in(ReservaService::MOTIVOS_RECHAZO)],
        ];
    }
}
