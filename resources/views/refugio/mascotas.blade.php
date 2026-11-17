@extends('layouts.app')

@section('titulo', 'Mis mascotas')

@section('contenido')
    <h1>Mascotas del refugio</h1>

    <p><a class="boton" href="{{ route('refugio.mascotas.crear') }}">Publicar mascota</a></p>

    <table class="tabla">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Edad</th>
                <th>Estado</th>
                <th>Solicitudes</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascotas as $mascota)
                <tr>
                    <td>
                        @if ($mascota->foto)
                            <img src="{{ asset('storage/'.$mascota->foto) }}" alt="{{ $mascota->nombre }}" width="60">
                        @endif
                    </td>
                    <td>{{ $mascota->nombre }}</td>
                    <td>{{ $mascota->especie }}</td>
                    <td>{{ $mascota->raza }}</td>
                    <td>{{ $mascota->edad_texto }}</td>
                    <td>{{ $mascota->estado }}</td>
                    <td>{{ $mascota->solicitudes_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No has publicado mascotas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
