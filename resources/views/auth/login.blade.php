@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="auth-contenedor">
        <section class="auth-tarjeta">
            <h1 class="auth-titulo">Iniciar sesión</h1>
            <p class="auth-subtitulo">Accede con tu cuenta de adoptante, refugio o administrador.</p>

            @include('partials.errores')

            <form method="POST" action="{{ route('login') }}" class="formulario">
                @csrf

                <div class="auth-campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@adopcion.test" required autofocus>
                </div>

                <div class="auth-campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <label class="check">
                    <input type="checkbox" name="remember" value="1"> Recordarme
                </label>

                <button type="submit" class="boton auth-boton">Entrar</button>
            </form>

            <p class="auth-pie">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
        </section>
    </div>
@endsection
