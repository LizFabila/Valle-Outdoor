<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Usuarios de desarrollo. Cambiar la contraseña antes de publicar el sitio. */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@valleoutdoor.test'], [
            'rol_id' => Rol::ADMINISTRADOR,
            'nombre' => 'Administrador',
            'apellido_paterno' => 'Valle',
            'apellido_materno' => 'Outdoor',
            'telefono' => '7260000000',
            'password' => 'valle2026',
        ]);

        // Clientes de prueba. Ana es la cuenta para probar el flujo de reserva.
        $clientes = [
            ['Ana', 'Ruiz', 'Morales', 'ana@correo.com'],
            ['Luis', 'Pérez', 'García', 'luis@correo.com'],
            ['Sofía', 'Díaz', null, 'sofia@correo.com'],
            ['Mariana', 'López', 'Hernández', 'mariana@correo.com'],
            ['Jorge', 'Castañeda', 'Ríos', 'jorge@correo.com'],
            ['Valeria', 'Mendoza', 'Cruz', 'valeria@correo.com'],
            ['Diego', 'Martínez', null, 'diego@correo.com'],
            ['Fernanda', 'Torres', 'Salas', 'fernanda@correo.com'],
            ['Ricardo', 'Paredes', 'Luna', 'ricardo@correo.com'],
            ['Andrea', 'González', 'Vega', 'andrea@correo.com'],
            ['Emilio', 'Navarro', null, 'emilio@correo.com'],
            ['Camila', 'Ortega', 'Reyes', 'camila@correo.com'],
        ];

        foreach ($clientes as $i => [$nombre, $paterno, $materno, $email]) {
            User::updateOrCreate(['email' => $email], [
                'rol_id' => Rol::CLIENTE,
                'nombre' => $nombre,
                'apellido_paterno' => $paterno,
                'apellido_materno' => $materno,
                'telefono' => '722'.str_pad((string) (1234571 + $i), 7, '0', STR_PAD_LEFT),
                'password' => 'valle2026',
            ]);
        }
    }
}
