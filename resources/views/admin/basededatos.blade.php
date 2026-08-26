@extends('admin.layout')

@section('title', 'admin')
<link rel="stylesheet" href="{{ asset('css/stylesBaseDeDatos.css') }}">
@section('content')
    <div class="container">
        <h1>Administrar Base de Datos</h1>

        <!-- Sección de Exportar e Importar -->
        <div class="grid-container">
            <!-- Exportar (Izquierda) -->
            <div class="section">
                <h2>Exportar Base de Datos</h2>
                <p>Exporta toda la base de datos a un archivo SQL.</p>
                <form action="{{ route('admin.backup.create') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        Create Backup Now
                    </button>
                </form>

                @if ($latestBackup = App\Http\Controllers\BackupController::getLatestBackup())
                    <div class="">
                        <h5>Latest Backup:</h5>
                        <p>{{ $latestBackup['name'] }}</p>
                        <a href="{{ route('admin.backup.download') }}" class="">
                            Download Latest Backup
                        </a>
                    </div>
                @endif

            </div>

            <!-- Importar (Derecha)-->
            <div class="section">
                <h2>Importar Base de Datos</h2>
                <p>Importa un archivo SQL para restaurar la base de datos.</p>
                <form action="{{ route('admin.importarDataBase') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="sql_file" class="form-control" accept=".sql" required>
                    <button type="submit" class="btn-custom btn-success">Importar</button>
                </form>
            </div>
        </div>

        <!-- Sección de Vaciar y Cargar Seeders -->
        <div class="section">
            <h2>Vaciar Base de Datos y Cargar Seeders</h2>
            <p>Vacía toda la base de datos y carga los seeders.</p>
            <form action="{{ route('admin.refreshDataBase') }}" method="POST">
                @csrf
                <button type="submit" class="btn-custom btn-danger" onclick="confirmRefresh(event)">Vaciar y Cargar
                    Seeders</button>
            </form>
        </div>
    </div>
    <script>
        function confirmRefresh(event) {
            // Prevenir el envío automático del formulario
            event.preventDefault();

            // Mostrar un cuadro de confirmación
            const isConfirmed = confirm(
                "¿Estás seguro de que deseas vaciar la base de datos?\nSe recomienda hacer una copia de seguridad antes."
            );

            // Si el usuario confirma, enviar el formulario
            if (isConfirmed) {
                document.getElementById('refresh-form').submit();
            }
        }
    </script>
@endsection
