@extends('admin.layout')

@section('title', 'Administrar Alumnos')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin_administrar_alumno.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="admin-dashboard-container">
        <div class="admin-card">
            <!-- Encabezado -->
            <div class="admin-header">
                <div class="header-content">
                    <i class="fas fa-user-graduate header-icon"></i>
                    <h2>Administración de Alumnos</h2>
                </div>
                <a href="{{ route('admin.registrarAlumno') }}" class="btn-add-new">
                    <i class="fas fa-plus-circle"></i> Nuevo Alumno
                </a>
            </div>
            <!-- Mensajes de estado -->
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif
            <!-- Filtros -->
            <form method="GET" action="{{ route('admin.administrarAlumno') }}">
                <div class="filters-panel">
                    <div class="filter-group">
                        <label for="matricula"><i class="fas fa-id-card"></i> Matrícula</label>
                        <input type="text" name="matricula" id="matricula" placeholder="Buscar por matrícula"
                            value="{{ request('matricula') }}">
                    </div>
                    <div class="filter-group">
                        <label for="unidad_academica"><i class="fas fa-university"></i> Unidad Académica</label>
                        <select name="unidad_academica" id="unidad_academica">
                            <option value="">Todas las unidades</option>
                            @foreach ($unidadesAcademicas as $unidad)
                                <option value="{{ $unidad }}" {{ $unidad == $unidadSeleccionada ? 'selected' : '' }}>
                                    {{ $unidad }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
            </form>
            <!-- Tabla de alumnos -->
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-id-card"></i> Matrícula</th>
                            <th><i class="fas fa-user"></i> Nombre</th>
                            <th><i class="fas fa-envelope"></i> Correo</th>
                            <th><i class="fas fa-university"></i> Unidad Académica</th>
                            <th><i class="fas fa-users"></i> Sección</th>
                            <th><i class="fas fa-building"></i> Bloque</th>
                            <th><i class="fas fa-cog"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alumnos as $alumno)
                            <!-- Fila normal -->
                            <tr data-id="{{ $alumno->matricula }}">
                                <td>{{ $alumno->matricula }}</td>
                                <td>{{ $alumno->nombre }}</td>
                                <td>{{ $alumno->correo }}</td>
                                <td>{{ $alumno->unidad_academica }}</td>
                                <td>{{ $alumno->seccion }}</td>
                                <td>{{ $alumno->bloque }}</td>
                                <td class="actions-cell">
                                    <button class="btn-edit" data-matricula="{{ $alumno->matricula }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.eliminarAlumno', ['matricula' => $alumno->matricula]) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete"
                                            onclick="return confirm('¿Está seguro de eliminar este alumno?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <!-- Fila de edición (oculta) -->
                            <tr id="editar-alumno-{{ $alumno->matricula }}" class="edit-row">
                                <form action="{{ route('admin.actualizarAlumno', ['matricula' => $alumno->matricula]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td>{{ $alumno->matricula }}</td>
                                    <td><input type="text" name="nombre" value="{{ $alumno->nombre }}" required></td>
                                    <td><input type="email" name="correo" value="{{ $alumno->correo }}" required></td>
                                    <td><input type="text" name="unidad_academica"
                                            value="{{ $alumno->unidad_academica }}" required></td>
                                    <td><input type="text" name="seccion" value="{{ $alumno->seccion }}" required></td>
                                    <td><input type="text" name="bloque" value="{{ $alumno->bloque }}" required></td>
                                    <td class="actions-cell">
                                        <button type="submit" class="btn-save">
                                            <i class="fas fa-save"></i>
                                        </button>
                                        <button type="button" class="btn-cancel">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </form>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="no-results">
                                    <i class="fas fa-info-circle"></i> No se encontraron alumnos
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Paginación -->
            <div class="pagination-container">
                {{ $alumnos->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Mostrar formulario de edición
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const matricula = this.dataset.matricula;
                    document.querySelector(`tr[data-id="${matricula}"]`).style.display = 'none';
                    document.getElementById(`editar-alumno-${matricula}`).style.display =
                        'table-row';
                });
            });

            // Cancelar edición
            document.querySelectorAll('.btn-cancel').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('tr');
                    const matricula = row.id.replace('editar-alumno-', '');
                    row.style.display = 'none';
                    document.querySelector(`tr[data-id="${matricula}"]`).style.display =
                    'table-row';
                });
            });
        });
    </script>
@endsection
