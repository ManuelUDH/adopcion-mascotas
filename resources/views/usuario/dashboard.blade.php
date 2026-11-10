@extends('layouts.app')

@section('titulo', 'Dashboard usuario')

@section('contenido')
    <h1>Dashboard - Usuario</h1>
    <p>Hola, {{ auth()->user()->name }}.</p>

    <div class="tarjetas">
        @foreach ($resumen as $titulo => $valor)
            <div class="tarjeta">
                <span class="tarjeta-valor">{{ $valor }}</span>
                <span>{{ $titulo }}</span>
            </div>
        @endforeach
    </div>

    <p>
        <a class="boton" href="{{ route('usuario.mascotas') }}">Ver mascotas</a>
        <a class="boton boton-secundario" href="{{ route('usuario.solicitudes') }}">Mis solicitudes</a>
    </p>
@endsection
