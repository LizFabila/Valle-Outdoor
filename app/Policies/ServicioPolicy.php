<?php

namespace App\Policies;

use App\Models\Servicio;
use App\Models\User;

class ServicioPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin();
    }

    public function view(User $user, Servicio $servicio): bool
    {
        return $user->esAdmin();
    }

    public function create(User $user): bool
    {
        return $user->esAdmin();
    }

    public function update(User $user, Servicio $servicio): bool
    {
        return $user->esAdmin();
    }

    public function delete(User $user, Servicio $servicio): bool
    {
        return $user->esAdmin();
    }
}
