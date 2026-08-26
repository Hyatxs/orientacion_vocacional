@extends('admin.layout')

@section('title', 'Importar Docentes')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/stylesSubirDocentes.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <div class="import-container">
        <div class="import-card">
            <div class="import-header">
                <i class="fas fa-user-graduate header-icon"></i>
                <h2>Importar Docentes</h2>
                <p class="import-subtitle">Suba archivos Excel con la información de los docentes</p>
            </div>
            @if (session('success'))
                <div class="import-alert success">
                    <i class="fas fa-check-circle"></i>
                    <div class="alert-content">
                        <h4>Importación exitosa</h4>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            @if ($errors->any())
                <div class="import-alert error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div class="alert-content">
                        <h4>Errores en la importación</h4>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
            <!-- Sección de Tutores y Orientadores -->
            <div class="std-container">
                <div class="docente-section tutor-section">
                    <!-- Formulario (lado izquierdo) -->
                    <div class="import-type-card">
                        <div class="card-header tutor">
                            <i class="fas fa-chalkboard-teacher card-icon"></i>
                            <h3>Importar Tutores</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.importarTutores') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="file-upload-container">
                                    <div class="file-upload-box">
                                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                        <h4>Seleccione el archivo</h4>
                                        <p class="file-types">Formatos aceptados: .xlsx, .xls, .csv</p>
                                        <input type="file" name="import_file" id="import_file_tutores" class="file-input" required>
                                        <label for="import_file_tutores" class="file-label">
                                            <i class="fas fa-folder-open"></i> Examinar
                                        </label>
                                        <div id="file-name-tutores" class="file-name-display">Ningún archivo seleccionado</div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-upload"></i> Importar Tutores
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Instrucciones (lado derecho) -->
                    <div class="instructions-card">
                        <div class="instructions-header">
                            <i class="fas fa-info-circle"></i>
                            <h4>Instrucciones para Tutores</h4>
                        </div>
                        <div class="instructions-content">
                            <ul>
                                <li><strong>Columnas requeridas:</strong> Código, Nombre, Correo, Departamento</li>
                                <li><strong>Formato:</strong> La primera fila debe contener los encabezados</li>
                                <li><strong>Ejemplo:</strong>
                                    <div class="example-table">
                                        <table>
                                            <tr>
                                                <th>Código</th>
                                                <th>Nombre</th>
                                                <th>Correo</th>
                                                <th>Departamento</th>
                                            </tr>
                                            <tr>
                                                <td>T001</td>
                                                <td>María Pérez</td>
                                                <td>maria@ejemplo.com</td>
                                                <td>Matemáticas</td>
                                            </tr>
                                        </table>
                                    </div>
                                </li>
                                <li>
                                    <a href="#" class="template-link">
                                        <i class="fas fa-download"></i> Descargar plantilla para Tutores
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Sección de Orientadores -->
                <div class="docente-section orientador-section">
                    <!-- Formulario (lado izquierdo) -->
                    <div class="import-type-card">
                        <div class="card-header orientador">
                            <i class="fas fa-user-tie card-icon"></i>
                            <h3>Importar Orientadores</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.importarOrientadores') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="file-upload-container">
                                    <div class="file-upload-box">
                                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                        <h4>Seleccione el archivo</h4>
                                        <p class="file-types">Formatos aceptados: .xlsx, .xls, .csv</p>
                                        <input type="file" name="import_file" id="import_file_orientadores" class="file-input" required>
                                        <label for="import_file_orientadores" class="file-label">
                                            <i class="fas fa-folder-open"></i> Examinar
                                        </label>
                                        <div id="file-name-orientadores" class="file-name-display">Ningún archivo seleccionado</div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-upload"></i> Importar Orientadores
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Instrucciones (lado derecho) -->
                    <div class="instructions-card">
                        <div class="instructions-header">
                            <i class="fas fa-info-circle"></i>
                            <h4>Instrucciones para Orientadores</h4>
                        </div>
                        <div class="instructions-content">
                            <ul>
                                <li><strong>Columnas requeridas:</strong> Código, Nombre, Correo, Departamento, Especialidad</li>
                                <li><strong>Formato:</strong> La primera fila debe contener los encabezados</li>
                                <li><strong>Ejemplo:</strong>
                                    <div class="example-table">
                                        <table>
                                            <tr>
                                                <th>Código</th>
                                                <th>Nombre</th>
                                                <th>Correo</th>
                                                <th>Departamento</th>
                                                <th>Especialidad</th>
                                            </tr>
                                            <tr>
                                                <td>O001</td>
                                                <td>Carlos Gómez</td>
                                                <td>carlos@ejemplo.com</td>
                                                <td>Psicología</td>
                                                <td>Orientación Vocacional</td>
                                            </tr>
                                        </table>
                                    </div>
                                </li>
                                <li>
                                    <a href="#" class="template-link">
                                        <i class="fas fa-download"></i> Descargar plantilla para Orientadores
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bottom-actions">
                <a href="{{ route('admin') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al Panel
                </a>
            </div>
        </div>
    </div>
    <script>
        // Mostrar nombre del archivo seleccionado
        document.getElementById('import_file_tutores').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Ningún archivo seleccionado';
            document.getElementById('file-name-tutores').textContent = fileName;
        });
        document.getElementById('import_file_orientadores').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Ningún archivo seleccionado';
            document.getElementById('file-name-orientadores').textContent = fileName;
        });
    </script>
@endsection
