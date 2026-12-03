@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="hero">
        @guest
            <h1>Plataforma de Adopción de Mascotas</h1>
            <p>Conectamos refugios con personas responsables que desean darle un hogar a una mascota.</p>
            <div class="form-linea">
                <a class="boton" href="{{ route('login') }}">Iniciar sesión</a>
                <a class="boton boton-secundario" href="{{ route('register') }}">Crear cuenta</a>
            </div>
        @endguest

        @auth
            <h1>Bienvenido, {{ auth()->user()->name }}</h1>
            <p>Rol actual: {{ auth()->user()->role }}</p>
            <p><a class="boton" href="{{ route('dashboard') }}">Ir al dashboard</a></p>
        @endauth
    </section>

    <section class="catalogo-inicio">
        <h2>Mascotas buscando hogar</h2>

        <div class="catalogo-grid">
            @forelse ($mascotas as $mascota)
                <article class="mascota-card">
                    @if ($mascota->foto)
                        <img src="{{ asset('storage/' . $mascota->foto) }}" alt="{{ $mascota->nombre }}" class="mascota-foto">
                    @else
                        <div class="mascota-placeholder">{{ $mascota->especie }}</div>
                    @endif

                    <div class="mascota-cuerpo">
                        <div class="mascota-cabecera">
                            <h3>{{ $mascota->nombre }}</h3>
                            <span class="mascota-etiqueta">{{ $mascota->especie }}</span>
                        </div>
                        <p class="mascota-meta">{{ $mascota->raza }} · {{ $mascota->edad_texto }} · {{ $mascota->estado }}</p>
                        <p class="mascota-desc">{{ \Illuminate\Support\Str::limit($mascota->descripcion, 90) }}</p>
                        <p class="mascota-refugio">Refugio: {{ $mascota->refugio }}</p>

                        @if ($mascota->estado === 'Disponible')
                            @guest
                                <a class="boton" href="{{ route('login') }}">Inicia sesión para adoptar</a>
                            @endguest

                            @auth
                                @if (auth()->user()->role === 'usuario')
                                    <a class="boton" href="{{ route('usuario.solicitar', ['mascota' => $mascota->id]) }}">Solicitar adopción</a>
                                @endif
                            @endauth
                        @else
                            <span class="boton boton-deshabilitado">{{ $mascota->estado }}</span>
                        @endif
                    </div>
                </article>
            @empty
                <p>No hay mascotas disponibles en este momento.</p>
            @endforelse
        </div>

        @if ($mascotas->hasPages())
            <nav class="paginacion" aria-label="Paginación de mascotas">
                @if ($mascotas->onFirstPage())
                    <span class="boton boton-deshabilitado">Anterior</span>
                @else
                    <a class="boton boton-secundario" href="{{ $mascotas->previousPageUrl() }}">Anterior</a>
                @endif

                <span class="paginacion-info">Página {{ $mascotas->currentPage() }} de {{ $mascotas->lastPage() }}</span>

                @if ($mascotas->hasMorePages())
                    <a class="boton" href="{{ $mascotas->nextPageUrl() }}">Siguiente</a>
                @else
                    <span class="boton boton-deshabilitado">Siguiente</span>
                @endif
            </nav>
        @endif
    </section>
@endsection
