@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    @guest
        <h1>Plataforma de Adopción de Mascotas</h1>
        <p>Conectamos refugios con personas que desean adoptar una mascota.</p>
        <p>
            <a class="boton" href="{{ route('login') }}">Iniciar sesión</a>
            <a class="boton boton-secundario" href="{{ route('register') }}">Crear cuenta</a>
        </p>
    @endguest

    @auth
        <h1>Bienvenido, {{ auth()->user()->name }}</h1>
        <p>Rol actual: {{ auth()->user()->role }}</p>
        <p><a class="boton" href="{{ route('dashboard') }}">Ir al dashboard</a></p>
    @endauth
@endsection
