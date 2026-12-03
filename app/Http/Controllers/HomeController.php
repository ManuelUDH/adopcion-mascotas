<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\User;
use App\Models\Visita;

class HomeController extends Controller
{
    public function welcome()
    {
        $mascotas = Mascota::latest()->paginate(6);

        return view('welcome', ['mascotas' => $mascotas]);
    }

    public function dashboard()
    {
        $user = auth()->user();
        $rol = $user->role;

        if ($rol === User::ROL_ADMINISTRADOR) {
            return view('admin.dashboard', [
                'resumen' => [
                    'Solicitudes pendientes' => Solicitud::where('estado', 'Pendiente')->count(),
                    'Visitas programadas' => Visita::count(),
                    'Adopciones aprobadas' => Solicitud::where('estado', 'Aprobada')->count(),
                ],
            ]);
        }

        if ($rol === User::ROL_REFUGIO) {
            $misMascotas = Mascota::where('refugio', $user->name);
            $mascotaIds = (clone $misMascotas)->pluck('id');

            return view('refugio.dashboard', [
                'resumen' => [
                    'Mascotas publicadas' => (clone $misMascotas)->count(),
                    'Solicitudes recibidas' => Solicitud::whereIn('mascota_id', $mascotaIds)->count(),
                    'Mascotas en proceso' => (clone $misMascotas)->where('estado', 'En proceso')->count(),
                ],
            ]);
        }

        return view('usuario.dashboard', [
            'resumen' => [
                'Mascotas disponibles' => Mascota::disponibles()->count(),
                'Mis solicitudes' => $user->solicitudes()->count(),
                'Solicitudes pendientes' => $user->solicitudes()->where('estado', 'Pendiente')->count(),
            ],
        ]);
    }
}
