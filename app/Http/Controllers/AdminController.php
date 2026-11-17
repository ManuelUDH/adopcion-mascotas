<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function listaVisitas(): array
    {
        return [
            ['id' => 1, 'solicitud' => 102, 'solicitante' => 'Usuario Adoptante', 'mascota' => 'Michi', 'fecha' => '2026-11-12', 'hora' => '10:00', 'tipo' => 'Visita'],
            ['id' => 2, 'solicitud' => 105, 'solicitante' => 'Carla Mendoza', 'mascota' => 'Nala', 'fecha' => '2026-11-14', 'hora' => '16:30', 'tipo' => 'Entrevista'],
        ];
    }

    public function solicitudes()
    {
        $solicitudes = Solicitud::with(['user', 'mascota'])->latest()->get();

        return view('admin.solicitudes', ['solicitudes' => $solicitudes]);
    }

    public function resolver(Request $request, int $id)
    {
        $datos = $request->validate([
            'decision' => ['required', 'in:aprobar,rechazar'],
        ]);

        $solicitud = Solicitud::pendientes()->findOrFail($id);
        $solicitud->resolver($datos['decision']);

        return redirect()
            ->route('admin.solicitudes')
            ->with('ok', "La solicitud #{$id} quedó {$solicitud->estado}.");
    }

    public function visitas()
    {
        return view('admin.visitas', ['visitas' => $this->listaVisitas()]);
    }

    public function crearVisita()
    {
        $solicitudes = Solicitud::with(['user', 'mascota'])->where('estado', 'Aprobada')->get();

        return view('admin.visita-crear', ['solicitudes' => $solicitudes]);
    }

    public function guardarVisita(Request $request)
    {
        $request->validate([
            'solicitud' => ['required', 'integer', Rule::exists('solicitudes', 'id')->where('estado', 'Aprobada')],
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
