@extends('admin.layout')

@section('title', 'Importar Examen')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/subirAlumno.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <div class="import-container">
        <div class="import-card">
            <div class="import-header">
                <i class="fas fa-file-import header-icon"></i>
                <h2>Importar Examen</h2>
                <p class="import-subtitle">Suba un archivo Excel con la información del examen</p>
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
                    <form action="{{ url('/admin/importar-encuesta') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="file-upload-container">
                            <div class="file-upload-box">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <h4>Seleccione el archivo</h4>
                                <p class="file-types">Formatos aceptados: .xlsx, .xls, .csv</p>
                                <input type="file" name="import_file" id="import_file_examen" class="file-input"
                                    required>
                                <label for="import_file_examen" class="file-label">
                                    <i class="fas fa-folder-open"></i> Examinar
                                </label>
                                <div id="file-name-examen" class="file-name-display">Ningún archivo seleccionado</div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <a href="{{ route('admin') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Importar Examen
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Columna derecha: Instrucciones -->
                <div class="import-instructions">
                    <h4><i class="fas fa-info-circle"></i> Instrucciones para el archivo</h4>
                    <ul>
                        <li>El archivo debe contener los siguientes campos: Titulo, Descripcion, Preguntas, Respuestas,
                            Interpretaciones.</li>
                        <li>Si contiene diferentes áreas, cada una debe estar en una hoja separada, y el nombre de la hoja
                            debe corresponder al título del área</li>
                        <li>La primera fila debe contener los encabezados de las columnas</li>
                        <li>El tamaño máximo permitido es de 5mb</li>
                        <li>Le recomendamos rellenar la plantilla proporcionada</li>
                    </ul>
                    <a href="{{ asset('plantillas/plantilla-examenes.xlsx') }}" class="template-link" download>
                        <li><i class="fas fa-download"></i> Descargar plantilla para Exámenes</li>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mostrar nombre del archivo seleccionado
        document.getElementById('import_file_examen').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Ningún archivo seleccionado';
            document.getElementById('file-name-examen').textContent = fileName;
        });
    </script>
@endsection
