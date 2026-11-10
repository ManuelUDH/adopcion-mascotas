@extends('layouts.app')

@section('titulo', 'Programar visita')

@section('contenido')
    <h1>Programar visita o entrevista</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('admin.visitas.guardar') }}" class="formulario">
        @csrf

        <label for="solicitud">Solicitud aprobada</label>
        <select id="solicitud" name="solicitud" required>
            <option value="">Selecciona</option>
            @foreach ($solicitudes as $solicitud)
                <option value="{{ $solicitud['id'] }}" @selected((string) old('solicitud') === (string) $solicitud['id'])>
                    #{{ $solicitud['id'] }} - {{ $solicitud['solicitante'] }} / {{ $solicitud['mascota'] }}
                </option>
            @endforeach
        </select>

        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" value="{{ old('fecha') }}" required>

        <label for="hora">Hora</label>
        <input type="time" id="hora" name="hora" value="{{ old('hora') }}" required>

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
            <option value="">Selecciona</option>
            <option value="visita" @selected(old('tipo') === 'visita')>Visita</option>
            <option value="entrevista" @selected(old('tipo') === 'entrevista')>Entrevista</option>
        </select>

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>

        <button type="submit" class="boton">Guardar</button>
    </form>
@endsection
