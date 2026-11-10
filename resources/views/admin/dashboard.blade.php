@extends('layouts.app')

@section('titulo', 'Dashboard administrador')

@section('contenido')
    <h1>Dashboard - Administrador</h1>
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
        <a class="boton" href="{{ route('admin.solicitudes') }}">Ver solicitudes</a>
        <a class="boton boton-secundario" href="{{ route('admin.visitas') }}">Ver visitas</a>
    </p>
@endsection
