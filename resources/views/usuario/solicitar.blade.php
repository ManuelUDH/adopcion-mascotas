@extends('layouts.app')

@section('titulo', 'Solicitar adopción')

@section('contenido')
    <h1>Solicitar adopción</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('usuario.solicitar.enviar') }}" class="formulario">
        @csrf

        <label for="mascota">Mascota</label>
        <select id="mascota" name="mascota" required>
            <option value="">Selecciona</option>
            @foreach ($mascotas as $mascota)
                <option value="{{ $mascota['id'] }}" @selected((string) old('mascota', $seleccionada) === (string) $mascota['id'])>
                    {{ $mascota['nombre'] }} - {{ $mascota['especie'] }} ({{ $mascota['raza'] }})
                </option>
            @endforeach
        </select>

        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" required>

        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" required>

        <label for="vivienda">Tipo de vivienda</label>
        <select id="vivienda" name="vivienda" required>
            <option value="">Selecciona</option>
            <option value="casa" @selected(old('vivienda') === 'casa')>Casa</option>
            <option value="departamento" @selected(old('vivienda') === 'departamento')>Departamento</option>
        </select>

        <label for="motivo">Motivo de la adopción</label>
        <textarea id="motivo" name="motivo" rows="4" required>{{ old('motivo') }}</textarea>

        <label class="check">
            <input type="checkbox" name="acepta_visita" value="1" @checked(old('acepta_visita'))>
            Acepto recibir una visita de verificación
        </label>

        <button type="submit" class="boton">Enviar solicitud</button>
    </form>
@endsection
