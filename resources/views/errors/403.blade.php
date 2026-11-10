@extends('layouts.app')

@section('titulo', 'Acceso denegado')

@section('contenido')
    <h1>403 - Acceso denegado</h1>
    <p>No tienes permiso para ver esta página con tu rol actual.</p>
    <p><a class="boton" href="{{ route('welcome') }}">Volver al inicio</a></p>
@endsection
