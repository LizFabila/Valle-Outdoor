<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Zona;

class ZonaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin();
    }

    public function create(User $user): bool
    {
        return $user->esAdmin();
    }

    public function update(User $user, Zona $zona): bool
    {
        return $user->esAdmin();
    }

    /** No se borra una zona que todavía tiene actividades: primero hay que moverlas. */
    public function delete(User $user, Zona $zona): bool
    {
        return $user->esAdmin() && ! $zona->actividades()->exists();
    }
}
