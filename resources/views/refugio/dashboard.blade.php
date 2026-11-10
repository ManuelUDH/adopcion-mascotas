@extends('layouts.app')

@section('titulo', 'Dashboard refugio')

@section('contenido')
    <h1>Dashboard - Refugio</h1>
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
        <a class="boton" href="{{ route('refugio.mascotas') }}">Mis mascotas</a>
        <a class="boton boton-secundario" href="{{ route('refugio.mascotas.crear') }}">Publicar mascota</a>
    </p>
@endsection
