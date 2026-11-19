@extends('layouts.app')

@section('titulo', 'Solicitudes')

@section('contenido')
    <h1>Solicitudes de adopción</h1>

    @include('partials.errores')

    <table class="tabla">
        <thead>
            <tr>
                <th>N°</th>
                <th>Solicitante</th>
                <th>Mascota</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->id }}</td>
                    <td>{{ $solicitud->user->name }}</td>
                    <td>{{ $solicitud->mascota->nombre }}</td>
                    <td>{{ $solicitud->created_at->format('Y-m-d') }}</td>
                    <td>{{ $solicitud->estado }}</td>
                    <td>
                        @if ($solicitud->estado === 'Pendiente')
                            <form method="POST" action="{{ route('admin.solicitudes.resolver', $solicitud->id) }}" class="form-linea">
                                @csrf
                                <button type="submit" name="decision" value="aprobar" class="boton">Aprobar</button>
                                <button type="submit" name="decision" value="rechazar" class="boton boton-acento">Rechazar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay solicitudes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
