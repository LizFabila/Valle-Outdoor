<?php

namespace App\Policies;

use App\Models\Resena;
use App\Models\User;

class ResenaPolicy
{
    public function viewAny(User $user): bool { return $user->esAdmin(); }
    public function update(User $user, Resena $r): bool { return $user->esAdmin(); }
    public function delete(User $user, Resena $r): bool { return $user->esAdmin(); }
}
