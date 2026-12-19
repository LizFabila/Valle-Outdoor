<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Usuario de desarrollo. Cambiar la contraseña antes de publicar el sitio. */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@valleoutdoor.test'],
            ['name' => 'Administrador', 'password' => 'valle2026', 'is_admin' => true],
        );
    }
}
