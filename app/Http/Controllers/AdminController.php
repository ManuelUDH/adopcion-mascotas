<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function solicitudes()
    {
        $solicitudes = Solicitud::with(['user', 'mascota'])->latest()->get();

        return view('admin.solicitudes', ['solicitudes' => $solicitudes]);
    }

    public function resolver(Request $request, int $id)
    {
        $request->validate([
            'decision' => ['required', 'in:aprobar,rechazar'],
        ]);

        $solicitud = Solicitud::where('estado', 'Pendiente')->findOrFail($id);

        if ($request->input('decision') === 'aprobar') {
            $solicitud->update(['estado' => 'Aprobada']);
            $solicitud->mascota->update(['estado' => 'Adoptada']);
        } else {
            $solicitud->update(['estado' => 'Rechazada']);
            $mascota = $solicitud->mascota;
            $tieneOtra = Solicitud::where('mascota_id', $mascota->id)
                ->whereIn('estado', ['Pendiente', 'Aprobada'])
                ->where('id', '!=', $solicitud->id)
                ->exists();

            if (! $tieneOtra) {
                $mascota->update(['estado' => 'Disponible']);
            }
        }

        $accion = $request->input('decision') === 'aprobar' ? 'aprobada' : 'rechazada';

        return redirect()
            ->route('admin.solicitudes')
            ->with('ok', "La solicitud #{$id} fue {$accion}.");
    }

    public function visitas()
    {
        $visitas = Visita::with(['solicitud.user', 'solicitud.mascota'])->latest()->get();

        return view('admin.visitas', ['visitas' => $visitas]);
    }

    public function crearVisita()
    {
        $solicitudes = Solicitud::with(['user', 'mascota'])
            ->where('estado', 'Aprobada')
            ->get();

        return view('admin.visita-crear', ['solicitudes' => $solicitudes]);
    }

    public function guardarVisita(Request $request)
    {
        $datos = $request->validate([
            'solicitud'     => ['required', 'integer', Rule::exists('solicitudes', 'id')->where('estado', 'Aprobada')],
            'fecha'         => ['required', 'date', 'after_or_equal:today'],
            'hora'          => ['required', 'date_format:H:i'],
            'tipo'          => ['required', 'in:visita,entrevista'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ]);

        Visita::create([
            'solicitud_id'  => $datos['solicitud'],
            'fecha'         => $datos['fecha'],
            'hora'          => $datos['hora'],
            'tipo'          => $datos['tipo'],
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        return redirect()
            ->route('admin.visitas')
            ->with('ok', 'Visita programada correctamente.');
    }
}
