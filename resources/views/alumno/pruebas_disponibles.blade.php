<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pruebas Disponibles</title>
    <!-- Enlaces a los estilos CSS y scripts JS -->
    <link rel="stylesheet" href="{{ asset('js/scriptPrueba.js') }}">
</head>
<body>
    <header>
        <!-- Encabezado de la página -->
    </header>

    <div class="container">
        <h2>Pruebas Disponibles</h2>
        <ul>
            @foreach ($pruebas as $prueba)
            <li><a href="{{ route('prueba.mostrar', ['prueba_id' => $prueba->id_prueba]) }}">{{ $prueba->titulo }}</a></li>
        @endforeach
        
        </ul>
    </div>

    <footer>
        <!-- Pie de página -->
    </footer>
</body>
</html>
