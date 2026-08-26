@extends('admin.layout')

@section('title', 'Importar Alumnos')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/subirAlumno.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <div class="import-container">
        <div class="import-card">
            <div class="import-header">
                <i class="fas fa-file-import header-icon"></i>
                <h2>Importar Alumnos</h2>
                <p class="import-subtitle">Suba un archivo Excel con la información de los alumnos</p>
            </div>
            <!-- Mensaje de éxito -->
            @if (session('success'))
                <div class="import-alert success">
                    <i class="fas fa-check-circle"></i>
                    <div class="alert-content">
                        <h4>Importación exitosa</h4>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            <!-- Mensajes de error -->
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
            <div class="import-content">
                <!-- Columna izquierda: Formulario -->
                <div class="import-form-container">
                    <form action="{{ route('admin.importarExcel') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="file-upload-container">
                            <div class="file-upload-box">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <h4>Seleccione el archivo</h4>
                                <p class="file-types">Formatos aceptados: .xlsx, .xls, .csv</p>
                                <input type="file" name="import_file" id="import_file_alumnos" class="file-input" required>
                                <label for="import_file_alumnos" class="file-label">
                                    <i class="fas fa-folder-open"></i> Examinar
                                </label>
                                <div id="file-name" class="file-name-display">Ningún archivo seleccionado</div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <a href="{{ route('admin') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Importar Alumnos
                            </button>
                        </div>
                    </form>
                </div>
                <!-- Columna derecha: Instrucciones -->
                <div class="import-instructions">
                    <h4><i class="fas fa-info-circle"></i> Instrucciones para el archivo</h4>
                    <ul>
                        <li>El archivo debe contener columnas para: Matrícula, Nombre, Correo_Electronico, Bloque, Unidad Académica y Sección</li>
                        <li>La primera fila debe contener los encabezados de las columnas</li>
                        <li>El tamaño máximo permitido es de 500mb</li>
                    </ul>
                    <!-- Ejemplo de tabla -->
                    <h5 style="margin-bottom: 0.5rem; font-size: 0.95rem;"> <li>Ejemplo de estructura:</li></h5>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
                            <thead>
                                <tr style="background-color: var(--light-gray-1);">
                                    <th style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Matrícula</th>
                                    <th style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Nombre</th>
                                    <th style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Correo</th>
                                    <th style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Bloque</th>
                                    <th style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Unidad Académica</th>
                                    <th style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Sección</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">A12345</td>
                                    <td style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Juan Pérez</td>
                                    <td style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">juan@ejemplo.com</td>
                                    <td style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Bloque A</td>
                                    <td style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Ingeniería</td>
                                    <td style="padding: 0.5rem; border: 1px solid var(--light-gray-3);">Sección 1</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <a href="#" class="template-link">
                        <li><i class="fas fa-download"></i> Descargar plantilla para Orientadores</li>
                    </a>
                </div>
            </div>
        </div>
    </div>
   <script>
    // Mostrar nombre del archivo seleccionado
    document.getElementById('import_file_alumnos').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Ningún archivo seleccionado';
        document.getElementById('file-name').textContent = fileName;
    });
</script>
@endsection
