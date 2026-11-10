@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <h1>Iniciar sesión</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('login') }}" class="formulario">
        @csrf

        <label for="email">Correo</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <label class="check">
            <input type="checkbox" name="remember" value="1"> Recordarme
        </label>

        <button type="submit" class="boton">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
@endsection
