<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bienvenido Alumno</title>
    <!-- Agrega aquí tus enlaces a CSS si es necesario -->
</head>
<body>
    <header>
        <!-- Aquí puedes incluir el encabezado de tu página si lo deseas -->
    </header>

    <main>
        <div>
            @if (Auth::check())
                <!-- Usuario autenticado -->
                <p>Bienvenido, {{ Auth::user()->nombre }}</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Salir</button>
                </form>

                <!-- Agregar enlace a las pruebas disponibles -->
                <a href="{{ route('prueba.disponibles') }}">Ver pruebas disponibles</a>
                
            @else
                <!-- Usuario no autenticado -->
                <p>Inicia sesión para acceder a esta página</p>
            @endif
        </div>
    </main>


    <footer>
        <!-- Aquí puedes incluir el pie de página de tu página si lo deseas -->
    </footer>

    <!-- Agrega aquí tus scripts de JavaScript si es necesario -->
</body>
</html>
