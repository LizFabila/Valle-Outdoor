<?php

namespace App\Policies;

use App\Enums\EstadoReserva;
use App\Models\Reserva;
use App\Models\User;

class ReservaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin();
    }

    public function view(User $user, Reserva $reserva): bool
    {
        return $user->esAdmin();
    }

    /** Solo se valida un pago que está esperando revisión. */
    public function validar(User $user, Reserva $reserva): bool
    {
        return $user->esAdmin() && $reserva->estado === EstadoReserva::PendienteValidacion;
    }
}
