<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    private function listaMascotas(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Luna', 'especie' => 'Perro', 'raza' => 'Labrador', 'edad' => '2 años', 'edad_anios' => 2, 'refugio' => 'Refugio Patitas', 'estado' => 'Disponible'],
            ['id' => 2, 'nombre' => 'Michi', 'especie' => 'Gato', 'raza' => 'Siamés', 'edad' => '1 año', 'edad_anios' => 1, 'refugio' => 'Refugio Patitas', 'estado' => 'Disponible'],
            ['id' => 3, 'nombre' => 'Rocky', 'especie' => 'Perro', 'raza' => 'Mestizo', 'edad' => '4 años', 'edad_anios' => 4, 'refugio' => 'Huellas Felices', 'estado' => 'Disponible'],
            ['id' => 4, 'nombre' => 'Nala', 'especie' => 'Gato', 'raza' => 'Mestizo', 'edad' => '3 años', 'edad_anios' => 3, 'refugio' => 'Huellas Felices', 'estado' => 'En proceso'],
            ['id' => 5, 'nombre' => 'Toby', 'especie' => 'Perro', 'raza' => 'Beagle', 'edad' => '6 meses', 'edad_anios' => 0.5, 'refugio' => 'Hogar Animal', 'estado' => 'Disponible'],
        ];
    }

    private function listaSolicitudes(): array
    {
        return [
            ['id' => 101, 'mascota' => 'Luna', 'fecha' => '2026-11-02', 'estado' => 'Pendiente', 'visita' => 'Sin programar'],
            ['id' => 102, 'mascota' => 'Michi', 'fecha' => '2026-10-28', 'estado' => 'Aprobada', 'visita' => '2026-11-12 10:00'],
        ];
    }

    public function mascotas(Request $request)
    {
        $mascotas = collect($this->listaMascotas())
            ->when($request->filled('especie'), fn ($c) => $c->where('especie', $request->input('especie')))
            ->when($request->filled('raza'), fn ($c) => $c->filter(fn ($m) => mb_stripos($m['raza'], $request->input('raza')) !== false))
            ->when($request->filled('edad_maxima'), fn ($c) => $c->filter(fn ($m) => $m['edad_anios'] <= (float) $request->input('edad_maxima')))
            ->values()
            ->all();

        return view('usuario.mascotas', ['mascotas' => $mascotas]);
    }

    public function solicitar(Request $request)
    {
        $disponibles = array_values(array_filter(
            $this->listaMascotas(),
            fn ($m) => $m['estado'] === 'Disponible'
        ));

        return view('usuario.solicitar', [
            'mascotas' => $disponibles,
            'seleccionada' => $request->input('mascota'),
        ]);
    }

    public function enviarSolicitud(Request $request)
    {
        $request->validate([
            'mascota' => ['required', 'integer'],
            'telefono' => ['required', 'string', 'max:20'],
            'direccion' => ['required', 'string', 'max:255'],
            'vivienda' => ['required', 'in:casa,departamento'],
            'motivo' => ['required', 'string', 'min:20', 'max:500'],
            'acepta_visita' => ['accepted'],
        ]);

        return redirect()
            ->route('usuario.solicitudes')
            ->with('ok', 'Los datos de la solicitud son válidos. Todavía no se guardan en la base de datos.');
    }

    public function solicitudes()
    {
        return view('usuario.solicitudes', ['solicitudes' => $this->listaSolicitudes()]);
    }
}
