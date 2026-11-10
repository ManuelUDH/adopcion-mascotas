@extends('layouts.app')

@section('titulo', 'Mis solicitudes')

@section('contenido')
    <h1>Mis solicitudes</h1>

    <table class="tabla">
        <thead>
            <tr>
                <th>N°</th>
                <th>Mascota</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Visita</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud['id'] }}</td>
                    <td>{{ $solicitud['mascota'] }}</td>
                    <td>{{ $solicitud['fecha'] }}</td>
                    <td>{{ $solicitud['estado'] }}</td>
                    <td>{{ $solicitud['visita'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No tienes solicitudes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
