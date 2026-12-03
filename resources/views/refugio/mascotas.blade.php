@extends('layouts.app')

@section('titulo', 'Mis mascotas')

@section('contenido')
    <h1>Mascotas del refugio</h1>

    @include('partials.errores')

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
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascotas as $mascota)
                <tr>
                    <td>
                        @if ($mascota->foto)
                            <img src="{{ asset('storage/' . $mascota->foto) }}" alt="{{ $mascota->nombre }}" width="56" height="56" style="object-fit: cover; border-radius: 6px;">
                        @else
                            <span>Sin foto</span>
                        @endif
                    </td>
                    <td>{{ $mascota->nombre }}</td>
                    <td>{{ $mascota->especie }}</td>
                    <td>{{ $mascota->raza }}</td>
                    <td>{{ $mascota->edad_texto }}</td>
                    <td>{{ $mascota->estado }}</td>
                    <td>{{ $mascota->solicitudes_count }}</td>
                    <td>
                        <div class="form-linea">
                            <a href="{{ route('refugio.mascotas.editar', $mascota->id) }}" class="boton">Editar</a>
                            <form method="POST" action="{{ route('refugio.mascotas.eliminar', $mascota->id) }}" class="form-linea" onsubmit="return confirm('¿Seguro que deseas eliminar a {{ $mascota->nombre }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="boton boton-acento">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No has publicado mascotas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
