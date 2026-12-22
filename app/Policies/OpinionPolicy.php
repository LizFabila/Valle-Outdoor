<?php

namespace App\Policies;

use App\Models\Opinion;
use App\Models\User;

class OpinionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin();
    }

    public function update(User $user, Opinion $opinion): bool
    {
        return $user->esAdmin();
    }

    public function delete(User $user, Opinion $opinion): bool
    {
        return $user->esAdmin();
    }
}
