<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\User;

class HomeController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        $rol = auth()->user()->role;

        if ($rol === User::ROL_ADMINISTRADOR) {
            return view('admin.dashboard', [
                'resumen' => [
                    'Solicitudes pendientes' => 3,
                    'Visitas programadas' => 2,
                    'Adopciones del mes' => 4,
                ],
            ]);
        }

        if ($rol === User::ROL_REFUGIO) {
            return view('refugio.dashboard', [
                'resumen' => [
                    'Mascotas publicadas' => 5,
                    'Solicitudes recibidas' => 3,
                    'Adopciones concretadas' => 4,
                ],
            ]);
        }

        return view('usuario.dashboard', [
            'resumen' => [
                'Mascotas disponibles' => Mascota::disponibles()->count(),
                'Mis solicitudes' => auth()->user()->solicitudes()->count(),
                'Solicitudes pendientes' => auth()->user()->solicitudes()->where('estado', 'Pendiente')->count(),
            ],
        ]);
    }
}
