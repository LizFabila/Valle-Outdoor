<?php

namespace App\Policies;

use App\Models\FotoGaleria;
use App\Models\User;

class FotoGaleriaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin();
    }

    public function create(User $user): bool
    {
        return $user->esAdmin();
    }

    public function update(User $user, FotoGaleria $foto): bool
    {
        return $user->esAdmin();
    }

    public function delete(User $user, FotoGaleria $foto): bool
    {
        return $user->esAdmin();
    }
}
