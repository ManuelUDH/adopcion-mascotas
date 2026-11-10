<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Adopción de Mascotas')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="cabecera">
        <a class="marca" href="{{ route('welcome') }}">Adopción de Mascotas</a>
        <nav class="menu">
            <a href="{{ route('welcome') }}">Inicio</a>

            @guest
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>

                @if (auth()->user()->role === 'usuario')
                    <a href="{{ route('usuario.mascotas') }}">Mascotas</a>
                    <a href="{{ route('usuario.solicitar') }}">Solicitar adopción</a>
                    <a href="{{ route('usuario.solicitudes') }}">Mis solicitudes</a>
                @endif

                @if (auth()->user()->role === 'refugio')
                    <a href="{{ route('refugio.mascotas') }}">Mis mascotas</a>
                    <a href="{{ route('refugio.mascotas.crear') }}">Publicar mascota</a>
                @endif

                @if (auth()->user()->role === 'administrador')
                    <a href="{{ route('admin.solicitudes') }}">Solicitudes</a>
                    <a href="{{ route('admin.visitas') }}">Visitas</a>
                    <a href="{{ route('admin.visitas.crear') }}">Programar visita</a>
                @endif

                <span class="sesion">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}" class="form-salir">
                    @csrf
                    <button type="submit" class="boton boton-acento">Cerrar sesión</button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="contenido">
        @if (session('ok'))
            <div class="aviso aviso-ok">{{ session('ok') }}</div>
        @endif

        @yield('contenido')
    </main>

    <footer class="pie">
        Plataforma de Adopción de Mascotas - Lenguaje de Programación III
    </footer>
</body>
</html>
