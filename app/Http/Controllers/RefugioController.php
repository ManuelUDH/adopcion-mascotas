<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;

class RefugioController extends Controller
{
    public function mascotas(Request $request)
    {
        $mascotas = Mascota::delRefugio($request->user()->name)
            ->withCount('solicitudes')
            ->orderBy('nombre')
            ->get();

        return view('refugio.mascotas', ['mascotas' => $mascotas]);
    }

    public function crear()
    {
        return view('refugio.crear');
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'especie' => ['required', 'in:Perro,Gato,Otro'],
            'raza' => ['required', 'string', 'max:100'],
            'edad' => ['required', 'numeric', 'min:0', 'max:30'],
            'descripcion' => ['required', 'string', 'min:10', 'max:500'],
            'requisitos' => ['required', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        Mascota::create([
            'nombre' => $datos['nombre'],
            'especie' => $datos['especie'],
            'raza' => $datos['raza'],
            'edad_anios' => $datos['edad'],
            'descripcion' => $datos['descripcion'],
            'requisitos' => $datos['requisitos'],
            'foto' => $request->file('foto')?->store('mascotas', 'public'),
            'refugio' => $request->user()->name,
            'estado' => 'Disponible',
        ]);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'La mascota se publicó correctamente.');
    }
}
