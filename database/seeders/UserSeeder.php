<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Usuarios de desarrollo. Cambiar la contraseña antes de publicar el sitio. */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@valleoutdoor.test'],
            ['name' => 'Administrador', 'password' => 'valle2026', 'is_admin' => true],
        );

        // Cliente de prueba para el flujo de reserva con cuenta.
        User::updateOrCreate(
            ['email' => 'ana@correo.com'],
            ['name' => 'Ana Ruiz', 'telefono' => '7221234571', 'password' => 'valle2026', 'is_admin' => false],
        );
    }
}
