<?php

namespace App\Http\Requests\Reservas;

use App\Models\Horario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Los datos del cliente (nombre, correo, teléfono) salen de su cuenta: no se piden otra vez. */
class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $actividad = $this->route('actividad');

        return [
            'fecha' => ['required', 'date', 'after:today'],
            'horario_id' => ['required', 'integer', Rule::exists('horarios', 'id')->where('actividad_id', $actividad->id)->where('activo', true)],
            'personas' => ['required', 'integer', 'min:1', 'max:'.$actividad->cupo_maximo],
        ];
    }

    /** La salida elegida tiene que ser del mismo día de la semana que la fecha. */
    public function after(): array
    {
        return [function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $horario = Horario::find($this->input('horario_id'));
            if ($horario->dia_semana_id !== Carbon::parse($this->input('fecha'))->isoWeekday()) {
                $v->errors()->add('horario_id', 'Ese horario no sale el día que elegiste.');
            }
        }];
    }

    public function attributes(): array
    {
        return ['horario_id' => 'horario'];
    }

    public function messages(): array
    {
        return ['fecha.after' => 'Las reservas se hacen al menos con un día de anticipación.'];
    }

    public function horario(): Horario
    {
        return Horario::with('actividad')->findOrFail($this->input('horario_id'));
    }
}
