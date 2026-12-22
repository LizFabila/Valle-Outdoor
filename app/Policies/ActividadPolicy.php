<?php

namespace App\Policies;

use App\Models\Actividad;
use App\Models\User;

class ActividadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin();
    }

    public function view(User $user, Actividad $actividad): bool
    {
        return $user->esAdmin();
    }

    public function create(User $user): bool
    {
        return $user->esAdmin();
    }

    public function update(User $user, Actividad $actividad): bool
    {
        return $user->esAdmin();
    }

    public function delete(User $user, Actividad $actividad): bool
    {
        return $user->esAdmin();
    }
}
