<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Administrador', 'email' => 'admin@adopcion.test', 'role' => User::ROL_ADMINISTRADOR],
            ['name' => 'Refugio Patitas', 'email' => 'refugio@adopcion.test', 'role' => User::ROL_REFUGIO],
            ['name' => 'Huellas Felices', 'email' => 'contacto@huellasfelices.pe', 'role' => User::ROL_REFUGIO],
            ['name' => 'Usuario Adoptante', 'email' => 'usuario@adopcion.test', 'role' => User::ROL_USUARIO],
            ['name' => 'María Fernanda Gómez', 'email' => 'maria.gomez@gmail.com', 'role' => User::ROL_USUARIO],
            ['name' => 'Carlos Mendoza Ríos', 'email' => 'carlos.mendoza@gmail.com', 'role' => User::ROL_USUARIO],
            ['name' => 'Lucía Torres Vega', 'email' => 'lucia.torres@gmail.com', 'role' => User::ROL_USUARIO],
        ];

        foreach ($usuarios as $datos) {
            User::updateOrCreate(
                ['email' => $datos['email']],
                [
                    'name' => $datos['name'],
                    'role' => $datos['role'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
