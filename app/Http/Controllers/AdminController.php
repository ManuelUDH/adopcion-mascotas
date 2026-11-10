<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function listaSolicitudes(): array
    {
        return [
            ['id' => 101, 'solicitante' => 'Usuario Adoptante', 'mascota' => 'Luna', 'fecha' => '2026-11-02', 'estado' => 'Pendiente'],
            ['id' => 103, 'solicitante' => 'Ana Torres', 'mascota' => 'Rocky', 'fecha' => '2026-11-03', 'estado' => 'Pendiente'],
            ['id' => 102, 'solicitante' => 'Usuario Adoptante', 'mascota' => 'Michi', 'fecha' => '2026-10-28', 'estado' => 'Aprobada'],
            ['id' => 104, 'solicitante' => 'Luis Rojas', 'mascota' => 'Toby', 'fecha' => '2026-10-25', 'estado' => 'Rechazada'],
        ];
    }

    private function listaVisitas(): array
    {
        return [
            ['id' => 1, 'solicitud' => 102, 'solicitante' => 'Usuario Adoptante', 'mascota' => 'Michi', 'fecha' => '2026-11-12', 'hora' => '10:00', 'tipo' => 'Visita'],
            ['id' => 2, 'solicitud' => 105, 'solicitante' => 'Carla Mendoza', 'mascota' => 'Nala', 'fecha' => '2026-11-14', 'hora' => '16:30', 'tipo' => 'Entrevista'],
        ];
    }

    public function solicitudes()
    {
        return view('admin.solicitudes', ['solicitudes' => $this->listaSolicitudes()]);
    }

    public function resolver(Request $request, int $id)
    {
        $request->validate([
            'decision' => ['required', 'in:aprobar,rechazar'],
        ]);

        $accion = $request->input('decision') === 'aprobar' ? 'aprobada' : 'rechazada';

        return redirect()
            ->route('admin.solicitudes')
            ->with('ok', "La solicitud #{$id} se marcó como {$accion}. Todavía no se guarda en la base de datos.");
    }

    public function visitas()
    {
        return view('admin.visitas', ['visitas' => $this->listaVisitas()]);
    }

    public function crearVisita()
    {
        $solicitudes = array_values(array_filter(
            $this->listaSolicitudes(),
            fn ($s) => $s['estado'] === 'Aprobada'
        ));

        return view('admin.visita-crear', ['solicitudes' => $solicitudes]);
    }

    public function guardarVisita(Request $request)
    {
        $request->validate([
            'solicitud' => ['required', 'integer'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'tipo' => ['required', 'in:visita,entrevista'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ]);

        return redirect()
            ->route('admin.visitas')
            ->with('ok', 'Los datos de la visita son válidos. Todavía no se guardan en la base de datos.');
    }
}
