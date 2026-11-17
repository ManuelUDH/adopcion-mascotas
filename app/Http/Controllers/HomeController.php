<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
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
                    'Solicitudes pendientes' => Solicitud::pendientes()->count(),
                    'Mascotas disponibles' => Mascota::disponibles()->count(),
                    'Adopciones del mes' => Solicitud::where('estado', 'Aprobada')->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year)->count(),
                ],
            ]);
        }

        if ($rol === User::ROL_REFUGIO) {
            $refugio = auth()->user()->name;

            return view('refugio.dashboard', [
                'resumen' => [
                    'Mascotas publicadas' => Mascota::delRefugio($refugio)->count(),
                    'Solicitudes recibidas' => Solicitud::whereHas('mascota', fn ($q) => $q->delRefugio($refugio))->count(),
                    'Adopciones concretadas' => Mascota::delRefugio($refugio)->where('estado', 'Adoptada')->count(),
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
