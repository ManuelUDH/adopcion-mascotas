<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function mascotas(Request $request)
    {
        $mascotas = Mascota::filtrar($request->only(['especie', 'raza', 'edad_maxima']))
            ->orderBy('nombre')
            ->get();

        return view('usuario.mascotas', ['mascotas' => $mascotas]);
    }

    public function solicitar(Request $request)
    {
        return view('usuario.solicitar', [
            'mascotas' => Mascota::disponibles()->orderBy('nombre')->get(),
            'seleccionada' => $request->input('mascota'),
        ]);
    }

    public function enviarSolicitud(Request $request)
    {
        $datos = $request->validate([
            'mascota' => ['required', 'integer', Rule::exists('mascotas', 'id')->where('estado', 'Disponible')],
            'telefono' => ['required', 'string', 'max:20'],
            'direccion' => ['required', 'string', 'max:255'],
            'vivienda' => ['required', 'in:casa,departamento'],
            'motivo' => ['required', 'string', 'min:20', 'max:500'],
            'acepta_visita' => ['accepted'],
        ]);

        Solicitud::registrar($request->user(), $datos);

        return redirect()
            ->route('usuario.solicitudes')
            ->with('ok', 'Tu solicitud de adopción fue registrada correctamente.');
    }

    public function solicitudes(Request $request)
    {
        $solicitudes = $request->user()
            ->solicitudes()
            ->with('mascota')
            ->latest()
            ->get();

        return view('usuario.solicitudes', ['solicitudes' => $solicitudes]);
    }
}
