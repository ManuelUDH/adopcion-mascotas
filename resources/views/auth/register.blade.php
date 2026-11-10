@extends('layouts.app')

@section('titulo', 'Registro')

@section('contenido')
    <h1>Crear cuenta</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('register') }}" class="formulario">
        @csrf

        <label for="name">Nombre</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>

        <label for="email">Correo</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="tipo">Tipo de cuenta</label>
        <select id="tipo" name="tipo" required>
            <option value="">Selecciona</option>
            <option value="usuario" @selected(old('tipo') === 'usuario')>Usuario (adoptante)</option>
            <option value="refugio" @selected(old('tipo') === 'refugio')>Refugio</option>
        </select>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirmation">Confirmar contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button type="submit" class="boton">Registrarme</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
@endsection
