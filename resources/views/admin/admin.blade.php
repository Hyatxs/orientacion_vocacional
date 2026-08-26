@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')
<link rel="stylesheet" href="{{ asset('css/bienvenido.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="admin-wrapper">
    <div class="admin-container">
        <header class="admin-header">
            <h1 class="admin-title">
                <i class="bi bi-speedometer2"></i> Panel de Administración
            </h1>
            <p class="admin-subtitle">Gestión del sistema académico</p>
        </header>

        <!-- Fila superior con 3 tarjetas -->
        <div class="top-row">
            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div class="card-content">
                    <h3>Encuestas</h3>
                    <span class="card-value">{{ $totalEncuestas ?? 0 }}</span>
                    <a href="{{ route('admin.evaluaciones') }}" class="card-action">
                        Gestionar <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="card-content">
                    <h3>Progreso</h3>
                    <p class="card-description">Monitoreo en tiempo real</p>
                    <a href="{{ route('admin.progresoPrueba') }}" class="card-action">
                        Ver detalles <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="card-content">
                    <h3>Alumnos</h3>
                    <span class="card-value">{{ $totalAlumnos ?? 0 }}</span>
                    <a href="{{ route('admin.administrarAlumno') }}" class="card-action">
                        Administrar <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Fila inferior con 2 tarjetas centradas -->
        <div class="bottom-row">
            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="card-content">
                    <h3>Orientadores</h3>
                    <span class="card-value">{{ $totalOrientadores ?? 0 }}</span>
                    <a href="{{ route('admin.administrarOrientadores') }}" class="card-action">
                        Gestionar <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="dashboard-card card-logout">
                <div class="card-icon">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
                <div class="card-content">
                    <h3>Sesión</h3>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">
                            Cerrar sesión <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection