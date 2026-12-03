@extends('layouts.app')

@section('titulo', 'Editar mascota')

@section('contenido')
    <h1>Editar mascota</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('refugio.mascotas.actualizar', $mascota->id) }}" enctype="multipart/form-data" class="formulario">
        @csrf
        @method('PUT')

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $mascota->nombre) }}" required>

        <label for="especie">Especie</label>
        <select id="especie" name="especie" required>
            <option value="">Selecciona</option>
            <option value="Perro" @selected(old('especie', $mascota->especie) === 'Perro')>Perro</option>
            <option value="Gato" @selected(old('especie', $mascota->especie) === 'Gato')>Gato</option>
            <option value="Otro" @selected(old('especie', $mascota->especie) === 'Otro')>Otro</option>
        </select>

        <label for="raza">Raza</label>
        <input type="text" id="raza" name="raza" value="{{ old('raza', $mascota->raza) }}" required>

        <label for="edad">Edad (años)</label>
        <input type="number" id="edad" name="edad" min="0" max="30" step="0.5" value="{{ old('edad', $mascota->edad_anios) }}" required>

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion', $mascota->descripcion) }}</textarea>

        <label for="requisitos">Requisitos de adopción</label>
        <textarea id="requisitos" name="requisitos" rows="3" required>{{ old('requisitos', $mascota->requisitos) }}</textarea>

        @if ($mascota->foto)
            <div>
                <p>Foto actual:</p>
                <img src="{{ asset('storage/' . $mascota->foto) }}" alt="{{ $mascota->nombre }}" width="96" height="96" style="object-fit: cover; border-radius: 6px;">
                <label class="check" style="margin-top: 8px;">
                    <input type="checkbox" name="eliminar_foto" value="1" @checked(old('eliminar_foto'))> Eliminar foto actual
                </label>
            </div>
        @endif

        <label for="foto">Nueva foto (opcional)</label>
        <input type="file" id="foto" name="foto" accept="image/*">

        <div class="form-linea">
            <button type="submit" class="boton">Actualizar</button>
            <a href="{{ route('refugio.mascotas') }}" class="boton boton-secundario">Cancelar</a>
        </div>
    </form>
@endsection
