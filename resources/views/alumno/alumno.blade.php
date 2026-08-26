@extends('alumno.layout')

@section('title', 'Bienvenido Alumno')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/alumno.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <main class="main">
        <div class="main-container">
            <div class="welcome-title-container">
                <h1><i class="fas fa-graduation-cap"></i> Acceso Estudiantil</h1>
                <p>Sistema de evaluación y seguimiento académico</p>
            </div>

            <div class="welcome-container">
                @if (Auth::check())
                    <!-- Usuario autenticado -->
                    <p class="welcome-message">Bienvenido de vuelta, <span
                            class="user-name">{{ Auth::user()->nombre }}</span></p>
                    <p>
                        Tienes <strong>{{ $numeroPruebas }}</strong> prueba{{ $numeroPruebas != 1 ? 's' : '' }}
                        disponible{{ $numeroPruebas != 1 ? 's' : '' }}.
                    </p>




                    <div class="action-buttons">
                        <a href="{{ route('prueba.disponibles') }}" class="btn btn-primary">
                            <i class="fas fa-list-check"></i> Ver pruebas disponibles
                        </a>

                        <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                            @csrf
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Usuario no autenticado -->
                    <p class="login-message">
                        <i class="fas fa-exclamation-circle"></i> Debes <a href="{{ route('login') }}"
                            class="login-link">iniciar sesión</a> para acceder
                    </p>
                @endif
            </div>
        </div>
    </main>
@endsection
