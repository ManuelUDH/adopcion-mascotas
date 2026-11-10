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
                <th>Vivienda</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->id }}</td>
                    <td>{{ $solicitud->mascota->nombre }}</td>
                    <td>{{ $solicitud->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $solicitud->vivienda }}</td>
                    <td>{{ $solicitud->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No tienes solicitudes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
