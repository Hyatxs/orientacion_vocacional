@extends('admin.layout')

@section('title', 'Administrar Pruebas')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/stylesEvaluacionesAdmin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="admin-pruebas-container">
        <div class="admin-card">
            <!-- Encabezado -->
            <div class="admin-header">
                <div class="header-content">
                    <i class="fas fa-file-alt header-icon"></i>
                    <h2>Administración de Pruebas</h2>
                </div>
                <a href="{{ route('admin.nuevaEncuestas') }}" class="btn-add-new">
                    <i class="fas fa-plus-circle"></i> Nueva Prueba
                </a>
            </div>


            <!-- Mensajes de estado -->
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            <!-- Filtros -->
            <form method="GET" action="{{ route('admin.evaluaciones') }}" class="filters-form">
                <div class="filters-panel">
                    <div class="filter-group">
                        <label for="search"><i class="fas fa-search"></i> Buscar por Nombre</label>
                        <input type="text" name="search" id="search" placeholder="Ingrese nombre de prueba..."
                            value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Buscar
                    </button>
                </div>
            </form>
            <div class="admin-manual">
                <h4>Accion para cada icono</h4>
                <ul class = "gloss">
                    <li><i class="fas fa-edit glos-edit"></i> Editar una prueba</li>
                    <li><i class="fas fa-file-export glos-export"></i> Exportar en excel resultados de una prueba</li>
                    <li><i class="fas fa-chart-line glos-prog"></i> Ver el progreso de una prueba</li>
                    <li><i class="fas fa-trash-alt glos-dele"></i> Eliminar una prueba</li>
                </ul>
            </div>
            <!-- Tabla de pruebas -->
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Número de Prueba</th>
                            <th><i class="fas fa-file-signature"></i> Nombre de la Prueba</th>
                            <th><i class="fas fa-cog"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pruebas as $prueba)
                            <tr>
                                <td>{{ $prueba->id_prueba }}</td>
                                <td>{{ $prueba->titulo }}</td>
                                <td class="actions-cell">
                                    <div class="actions-group">
                                        <a href="{{ route('admin.editarPrueba', $prueba->id_prueba) }}" class="btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.exportarPrueba', $prueba->id_prueba) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit" class="btn-export">
                                                <i class="fas fa-file-export"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.progresoPrueba.detalle', $prueba->id_prueba) }}"
                                            class="btn-progreso">
                                            <i class="fas fa-chart-line"></i>
                                        </a>
                                        <form action="{{ route('admin.eliminarPrueba', $prueba->id_prueba) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete"
                                                onclick="return confirm('¿Confirmas eliminar esta prueba?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="no-results">
                                    <i class="fas fa-info-circle"></i> No se encontraron pruebas
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="pagination-container">
                {{ $pruebas->onEachSide(1)->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>

    <script>
        document.querySelector('#search').addEventListener('input', function() {
            if (this.value.trim() === '') {
                const url = new URL(window.location.href);
                url.searchParams.delete('search');
                window.history.pushState({}, '', url);
            }
        });
    </script>
@endsection
