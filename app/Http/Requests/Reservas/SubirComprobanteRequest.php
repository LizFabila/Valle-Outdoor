<?php

namespace App\Http\Requests\Reservas;

use Illuminate\Foundation\Http\FormRequest;

class SubirComprobanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Solo se acepta comprobante si la reserva está sin pago o fue rechazada.
        return $this->route('reserva')->estado->aceptaComprobante();
    }

    public function rules(): array
    {
        return [
            'comprobante' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'comprobante.max' => 'El comprobante no puede pesar más de 5 MB.',
            'comprobante.mimes' => 'Sube el comprobante en JPG, PNG o PDF.',
        ];
    }
}
