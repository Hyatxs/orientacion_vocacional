<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
    <!-- Header original -->
    <nav class="navbar">
        <div class="navbar-left">
            <div class="logo-container">
                <img src="{{ asset('dist/img/escudoHeaderBUAP.png') }}" alt="Logo BUAP">
            </div>
        </div>
        <div class="navbar-center">
            <b>
                <span style="color: #00c9f0;">O</span>rientación
                <span style="color: #00c9f0;">V</span>ocaciónal Y
                <span style="color: #00c9f0;">P</span>rofesional
                <span style="color: #00c9f0;">B</span>UAP
            </b>
        </div>
        <div class="navbar-right">
            <!-- Espacio para menú si es necesario -->
        </div>
    </nav>
    <!-- Contenido principal con formulario mejorado -->
    <div class="container-flex">
        <div class="login-card">
            <div class="card-header-login">
                <div class="login-icon">
                    <i class="fas fa-user-shield"></i> <!-- Ícono elegante de Font Awesome -->
                </div>
                <h3>Iniciar Sesión</h3>
            </div>

            @if (session('error'))
                <div class="alert alert-danger m-3" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card-body-login">
                <form method="POST" action="{{ route('inicia-sesion') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="correo" class="form-label-login">Correo Institucional</label>
                        <input type="email" class="form-control form-control-login" name="correo" id="correo"
                            placeholder="usuario@correo.buap.mx" required>
                    </div>

                    <div class="mb-4">
                        <label for="matricula" class="form-label-login">Matrícula</label>
                        <input type="text" class="form-control form-control-login" name="matricula" id="matricula"
                            placeholder="Ej. 2021XXXXXX" required>
                    </div>

                    <div class="mb-4 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Mantener sesión iniciada</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-login text-white">
                            <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer original -->
    <footer class="footer">
        <div class="footer-left">
            <img src="{{ asset('dist/img/logo_buap.png') }}" alt="Logo" class="footer-image">
        </div>
        <div class="footer-center">
            <p>copyright @2025 | <a href="mailto:cuentss84@gmail.com">contacto</a></p>
        </div>
        <div class="footer-right">
            <p>Benemérita Universidad Autónoma de Puebla</p>
            <p>Calle 4 sur No.104</p>
            <p>Centro Histórico 72000</p>
            <p>Teléfono (222) 2 29 55 00</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
