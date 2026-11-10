@extends('layouts.app')

@section('titulo', 'Publicar mascota')

@section('contenido')
    <h1>Publicar mascota</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('refugio.mascotas.guardar') }}" enctype="multipart/form-data" class="formulario">
        @csrf

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>

        <label for="especie">Especie</label>
        <select id="especie" name="especie" required>
            <option value="">Selecciona</option>
            <option value="Perro" @selected(old('especie') === 'Perro')>Perro</option>
            <option value="Gato" @selected(old('especie') === 'Gato')>Gato</option>
            <option value="Otro" @selected(old('especie') === 'Otro')>Otro</option>
        </select>

        <label for="raza">Raza</label>
        <input type="text" id="raza" name="raza" value="{{ old('raza') }}" required>

        <label for="edad">Edad (años)</label>
        <input type="number" id="edad" name="edad" min="0" max="30" step="0.5" value="{{ old('edad') }}" required>

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion') }}</textarea>

        <label for="requisitos">Requisitos de adopción</label>
        <textarea id="requisitos" name="requisitos" rows="3" required>{{ old('requisitos') }}</textarea>

        <label for="foto">Foto</label>
        <input type="file" id="foto" name="foto" accept="image/*">

        <button type="submit" class="boton">Guardar</button>
    </form>
@endsection
