@extends('layouts.app')

@section('titulo', 'Visitas')

@section('contenido')
    <h1>Visitas y entrevistas</h1>

    <p><a class="boton" href="{{ route('admin.visitas.crear') }}">Programar visita</a></p>

    <table class="tabla">
        <thead>
            <tr>
                <th>N°</th>
                <th>Solicitud</th>
                <th>Solicitante</th>
                <th>Mascota</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Tipo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($visitas as $visita)
                <tr>
                    <td>{{ $visita->id }}</td>
                    <td>#{{ $visita->solicitud_id }}</td>
                    <td>{{ $visita->solicitud->user->name }}</td>
                    <td>{{ $visita->solicitud->mascota->nombre }}</td>
                    <td>{{ $visita->fecha }}</td>
                    <td>{{ $visita->hora }}</td>
                    <td>{{ ucfirst($visita->tipo) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No hay visitas programadas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
