@extends('layouts.app')

@section('titulo', 'Mascotas')

@section('contenido')
    <h1>Mascotas</h1>

    <form method="GET" action="{{ route('usuario.mascotas') }}" class="formulario formulario-linea">
        <label for="especie">Especie</label>
        <select id="especie" name="especie">
            <option value="">Todas</option>
            <option value="Perro" @selected(request('especie') === 'Perro')>Perro</option>
            <option value="Gato" @selected(request('especie') === 'Gato')>Gato</option>
        </select>

        <label for="raza">Raza</label>
        <input type="text" id="raza" name="raza" value="{{ request('raza') }}">

        <label for="edad_maxima">Edad máxima (años)</label>
        <input type="number" id="edad_maxima" name="edad_maxima" min="0" step="0.5" value="{{ request('edad_maxima') }}">

        <button type="submit" class="boton">Filtrar</button>
    </form>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Edad</th>
                <th>Descripción</th>
                <th>Refugio</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascotas as $mascota)
                <tr>
                    <td>{{ $mascota->nombre }}</td>
                    <td>{{ $mascota->especie }}</td>
                    <td>{{ $mascota->raza }}</td>
                    <td>{{ $mascota->edad_texto }}</td>
                    <td>{{ $mascota->descripcion }}</td>
                    <td>{{ $mascota->refugio }}</td>
                    <td>{{ $mascota->estado }}</td>
                    <td>
                        @if ($mascota->estado === 'Disponible')
                            <a href="{{ route('usuario.solicitar', ['mascota' => $mascota->id]) }}">Solicitar</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No hay mascotas con esos filtros.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
