<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RefugioController extends Controller
{
    public function mascotas(Request $request)
    {
        $mascotas = Mascota::withCount('solicitudes')
            ->where('refugio', $request->user()->name)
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
        $datos = $this->validarMascota($request);

        $ruta = $request->hasFile('foto')
            ? $request->file('foto')->store('mascotas', 'public')
            : null;

        Mascota::create([
            'nombre'      => $datos['nombre'],
            'especie'     => $datos['especie'],
            'raza'        => $datos['raza'],
            'edad_anios'  => $datos['edad'],
            'descripcion' => $datos['descripcion'],
            'requisitos'  => $datos['requisitos'],
            'foto'        => $ruta,
            'refugio'     => $request->user()->name,
            'estado'      => 'Disponible',
        ]);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Mascota publicada correctamente.');
    }

    public function editar(Request $request, int $id)
    {
        $mascota = $this->buscarPropia($request, $id);

        return view('refugio.editar', ['mascota' => $mascota]);
    }

    public function actualizar(Request $request, int $id)
    {
        $mascota = $this->buscarPropia($request, $id);
        $datos = $this->validarMascota($request);

        $ruta = $mascota->foto;
        if ($request->hasFile('foto')) {
            if ($mascota->foto) {
                Storage::disk('public')->delete($mascota->foto);
            }
            $ruta = $request->file('foto')->store('mascotas', 'public');
        } elseif ($request->boolean('eliminar_foto') && $mascota->foto) {
            Storage::disk('public')->delete($mascota->foto);
            $ruta = null;
        }

        $mascota->update([
            'nombre'      => $datos['nombre'],
            'especie'     => $datos['especie'],
            'raza'        => $datos['raza'],
            'edad_anios'  => $datos['edad'],
            'descripcion' => $datos['descripcion'],
            'requisitos'  => $datos['requisitos'],
            'foto'        => $ruta,
        ]);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Mascota actualizada correctamente.');
    }

    public function eliminar(Request $request, int $id)
    {
        $mascota = $this->buscarPropia($request, $id);

        if ($mascota->solicitudes()->exists()) {
            return redirect()
                ->route('refugio.mascotas')
                ->withErrors(['No se puede eliminar una mascota que tiene solicitudes registradas.']);
        }

        if ($mascota->foto) {
            Storage::disk('public')->delete($mascota->foto);
        }

        $mascota->delete();

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Mascota eliminada correctamente.');
    }

    private function buscarPropia(Request $request, int $id): Mascota
    {
        return Mascota::where('refugio', $request->user()->name)->findOrFail($id);
    }

    private function validarMascota(Request $request): array
    {
        return $request->validate([
            'nombre'      => ['required', 'string', 'max:100'],
            'especie'     => ['required', 'in:Perro,Gato,Otro'],
            'raza'        => ['required', 'string', 'max:100'],
            'edad'        => ['required', 'numeric', 'min:0', 'max:30'],
            'descripcion' => ['required', 'string', 'min:10', 'max:500'],
            'requisitos'  => ['required', 'string', 'max:500'],
            'foto'        => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
