@extends('admin.layout')

@section('title', 'Administrar Orientadores y Tutores')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/administrar_orientador.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="admin-orientadores-container">
        <div class="admin-card">
            <!-- Encabezado -->
            <div class="admin-header">
                <div class="header-content">
                    <i class="fas fa-chalkboard-teacher header-icon"></i>
                    <h2>Administración de Orientadores y Tutores</h2>
                </div>
                <a href="{{ route('admin.registrarOrientador') }}" class="btn-add-new">
                    <i class="fas fa-plus-circle"></i> Nuevo Registro
                </a>
            </div>

            <!-- Mensajes de estado -->
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Filtros -->
            <form method="GET" action="{{ route('admin.administrarOrientadores') }}" class="filters-form">
                <div class="filters-panel">
                    <div class="filter-group">
                        <label for="search"><i class="fas fa-search"></i> Buscar por Nombre</label>
                        <input type="text" name="search" id="search"
                               placeholder="Ingrese nombre..." value="{{ request('search') }}">
                    </div>

                    <div class="filter-group">
                        <label for="filtro_rango"><i class="fas fa-user-tag"></i> Tipo</label>
                        <select name="filtro_rango" id="filtro_rango">
                            <option value="">Todos los registros</option>
                            <option value="3" {{ request('filtro_rango') == 3 ? 'selected' : '' }}>Orientadores</option>
                            <option value="4" {{ request('filtro_rango') == 4 ? 'selected' : '' }}>Tutores</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Aplicar Filtros
                    </button>
                </div>
            </form>

            <!-- Tabla de orientadores/tutores -->
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> Nombre</th>
                            <th><i class="fas fa-university"></i> Unidad Académica</th>
                            <th><i class="fas fa-building"></i> Bloque</th>
                            <th><i class="fas fa-user-tag"></i> Tipo</th>
                            <th><i class="fas fa-cog"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orientadores as $orientador)
                            <tr>
                                <td>{{ $orientador->nombre }}</td>
                                <td>{{ $orientador->unidad_academica }}</td>
                                <td>{{ $orientador->bloque }}</td>
                                <td>
                                    @if ($orientador->rango == 3)
                                        <span class="badge orientador">Orientador</span>
                                    @elseif ($orientador->rango == 4)
                                        <span class="badge tutor">Tutor</span>
                                    @endif
                                </td>
                                <td class="actions-cell">
                                    <form action="{{ route('admin.eliminarOrientador', $orientador->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete"
                                                onclick="return confirm('¿Confirmas eliminar este registro?')">
                                            <i class="fas fa-trash-alt"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="no-results">
                                    <i class="fas fa-info-circle"></i> No se encontraron registros
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="pagination-container">
                {{ $orientadores->onEachSide(1)->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>

    <script>
        document.querySelector('#search').addEventListener('input', function() {
            if(this.value.trim() === '') {
                const url = new URL(window.location.href);
                url.searchParams.delete('search');
                window.history.pushState({}, '', url);
            }
        });

        document.querySelector('#filtro_rango').addEventListener('change', function() {
            if(this.value === '') {
                const url = new URL(window.location.href);
                url.searchParams.delete('filtro_rango');
                window.history.pushState({}, '', url);
            }
            this.form.submit();
        });
    </script>
@endsection
