@extends('admin.layout')

@section('title', 'Registrar Alumno')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/registrar_alumno.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="admin-form-wrapper">
        <div class="admin-form-card">
            <div class="form-header">
                <div class="header-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h1>Registro de Alumnos</h1>
                <p class="form-subtitle">Complete la información requerida para el registro académico</p>
            </div>

            @if ($errors->any())
                <div class="form-alert error">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="alert-content">
                        <h4>Errores en el formulario</h4>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form id="student-registration-form" action="{{ route('admin.guardarAlumno') }}" method="POST">
                @csrf

                <div id="student-entries-container">
                    <!-- Entradas dinámicas de alumnos -->
                </div>

                <div class="form-actions">
                    <button type="button" id="add-student-btn" class="btn btn-secondary">
                        <i class="fas fa-plus-circle"></i> Añadir Alumno
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Registros
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Función para crear una nueva entrada de alumno
        function createStudentEntry() {
            const entry = document.createElement('div');
            entry.className = 'student-entry';
            entry.innerHTML = `
                <div class="entry-header">
                    <span class="entry-number">1</span>
                    <h3 class="entry-title">Datos del Alumno</h3>
                </div>

                <div class="form-grid">
                    <div class="input-group">
                        <label for="matricula"><i class="fas fa-id-card"></i> Matrícula</label>
                        <input type="text" id="matricula" name="matricula[]" maxlength="9" required>
                    </div>

                    <div class="input-group">
                        <label for="correo"><i class="fas fa-envelope"></i> Correo Institucional</label>
                        <input type="email" id="correo" name="correo[]"  maxlength="50"required>
                    </div>

                    <div class="input-group">
                        <label for="nombre"><i class="fas fa-user"></i> Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre[]"  maxlength="50"required>
                    </div>

                    <div class="input-group">
                        <label for="bloque"><i class="fas fa-building"></i> Bloque</label>
                        <input type="text" id="bloque" name="bloque[]" maxlength="10" required>
                    </div>

                    <div class="input-group">
                        <label for="unidad"><i class="fas fa-university"></i> Unidad Académica</label>
                        <input type="text" id="unidad" name="unidad_academica[]"  maxlength="50"required>
                    </div>

                    <div class="input-group">
                        <label for="seccion"><i class="fas fa-users"></i> Sección</label>
                        <input type="text" id="seccion" name="seccion[]"  maxlength="10" required>
                    </div>
                </div>

                <div class="entry-footer">
                    <button type="button" class="btn-remove-entry">
                        <i class="fas fa-trash-alt"></i> Eliminar Registro
                    </button>
                </div>
            `;

            // Añadir evento al botón de eliminar
            entry.querySelector('.btn-remove-entry').addEventListener('click', function() {
                if(document.querySelectorAll('.student-entry').length > 1) {
                    entry.classList.add('fade-out');
                    setTimeout(() => {
                        entry.remove();
                        updateEntryNumbers();
                    }, 300);
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Acción no permitida',
                        text: 'Debe haber al menos un alumno registrado',
                        confirmButtonColor: '#006494'
                    });
                }
            });

            return entry;
        }

        // Actualizar números de entrada
        function updateEntryNumbers() {
            document.querySelectorAll('.student-entry').forEach((entry, index) => {
                entry.querySelector('.entry-number').textContent = index + 1;
                entry.querySelector('.entry-title').textContent =
                    index === 0 ? 'Datos del Alumno' : `Alumno Adicional ${index + 1}`;
            });
        }

        // Inicializar formulario
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('student-entries-container');
            container.appendChild(createStudentEntry());

            // Añadir nuevo alumno
            document.getElementById('add-student-btn').addEventListener('click', function() {
                const newEntry = createStudentEntry();
                container.appendChild(newEntry);
                updateEntryNumbers();

                // Scroll suave a la nueva entrada
                setTimeout(() => {
                    newEntry.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 100);
            });
        });
    </script>
@endsection
