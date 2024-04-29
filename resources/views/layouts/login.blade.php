<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos personalizados -->
    <style>
        .content-wrapper, .right-side, .main-footer, .main-header{
            margin-left: 0rem !important;
        }
        .btn-buap {
            background-color: #002d4a !important;
            border-color: #002d4a !important;
            border-radius: 0;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed vh-100">
    <div class="wrapper d-flex flex-column vh-100">
        <!-- Inicio nav menu superior -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light" style="background-color: #002d4a;">
            <!-- Icono BUAP Izquierdo -->
            <ul class="navbar-nav" style="color:white;">
                <li class="nav-item" style='color: #00c9f0;'>
                    <a class="logo">
                        <span class="logo-mini"><b></b></span>
                        <img src="{{ asset('dist/img/logo.png') }}"> <!--<b>DEMS</b>-->
                    </a>
                </li>
            </ul>

            <!-- Texto "Dirección de Educación Media Superior" -->
            <ul class="nav navbar-nav">
                <li class="navbar-lgn">
                    <a>
                        <b style="color:white; font-size: 1.5rem;">
                            <span style="color: #00c9f0;">D</span>irección de 
                            <span style="color: #00c9f0;">E</span>ducación 
                            <span style="color: #00c9f0;">M</span>edia 
                            <span style="color: #00c9f0;">S</span>uperior
                        </b>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- Fin nav menu superior -->

        <!-- Contenido del formulario -->
        <div class="container flex-grow-1">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header text-center" style="background-color: #ffffff; color: white;">
                            <img src="{{ asset('dist/img/login.png') }}" alt="Login" style="max-width: 100px; height: auto;">
                        </div>
                        
                        <div class="card-body">
                            <form method="POST" action="{{ route('inicia-sesion') }}">
                                @csrf

                                <div class="mb-3">
                                    <label for="correo" class="form-label">Correo:</label>
                                    <input type="email" class="form-control" name="correo" id="correo" placeholder="Correo Buap" required>
                                </div>

                                <div class="mb-3">
                                    <label for="matricula" class="form-label">Matrícula:</label>
                                    <input type="text" class="form-control" name="matricula" id="matricula" placeholder="Matrícula Buap" required>
                                </div>

                                <div class="mb-3 form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">Mantener sesión iniciada</label>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary" style="background-color: #002d4a;">Iniciar Sesión</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fin contenido del formulario -->

        <!-- Footer -->
        <footer class="page-footer" style="background-color:#002d4a; color:white; font-size: 12px;">
            <div class="container">
                <div class="row">
                   
                    <div class="col-md-4 d-flex align-items-center justify-content-start text-left" style="margin-top: 10px;">
                        <img src="{{ asset('dist/img/logo_buap.png') }}" width="30%">
                    </div>
                    
                    
                    
                    <div class="col-md-4 text-end ms-auto" style="margin-top: 10px;">
                        <span style="font-weight: bold;">
                            Benemérita Universidad Autónoma de Puebla<br>
                            Calle 4 sur No.104<br>
                            Centro Histórico 72000<br>
                            Teléfono (222) 2 29 55 00
                        </span>
                    </div>
                    
                    
                    
                    
                </div>
            </div>
            <div class="text-center">
                <span style="font-size: 12px;">Copyright © 2023 | <a style="text-decoration: none; color: white;" href="mailto:carmen.camacho@gmail.com">Contacto</a></span>
            </div>
        </footer>
        <!-- Fin Footer -->
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Agrega aquí tus scripts de JavaScript si es necesario -->
</body>
</html>
