<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RefugioController extends Controller
{
    private function listaMascotas(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Luna', 'especie' => 'Perro', 'raza' => 'Labrador', 'edad' => '2 años', 'estado' => 'Disponible', 'solicitudes' => 1],
            ['id' => 2, 'nombre' => 'Michi', 'especie' => 'Gato', 'raza' => 'Siamés', 'edad' => '1 año', 'estado' => 'Disponible', 'solicitudes' => 2],
            ['id' => 6, 'nombre' => 'Max', 'especie' => 'Perro', 'raza' => 'Pastor Alemán', 'edad' => '5 años', 'estado' => 'En proceso', 'solicitudes' => 1],
            ['id' => 7, 'nombre' => 'Mía', 'especie' => 'Gato', 'raza' => 'Mestizo', 'edad' => '8 meses', 'estado' => 'Adoptada', 'solicitudes' => 0],
        ];
    }

    public function mascotas()
    {
        return view('refugio.mascotas', ['mascotas' => $this->listaMascotas()]);
    }

    public function crear()
    {
        return view('refugio.crear');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'especie' => ['required', 'in:Perro,Gato,Otro'],
            'raza' => ['required', 'string', 'max:100'],
            'edad' => ['required', 'numeric', 'min:0', 'max:30'],
            'descripcion' => ['required', 'string', 'min:10', 'max:500'],
            'requisitos' => ['required', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Los datos de la mascota son válidos. Todavía no se guardan en la base de datos.');
    }
}
