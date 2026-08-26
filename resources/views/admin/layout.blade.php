<!DOCTYPE html>
<html lang="es">

<head>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Mi Aplicación')</title>
    <link rel="stylesheet" href="{{ asset('css/stylesAdmin.css') }}">
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="navbar-left">
                <p style="color: #fff; font-size: 3vh">Orientación Vocaciónal y Profesional BUAP</p>
            </div>
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <div class="navbar-right" id="navbar-right">

                <div class="dropdown">
                    <p class="dropdown-toggle" tabindex="0" role="button">Pruebas</p>
                    <div class="dropdown-content">
                        <a href="{{ route('admin.nuevaEncuestas') }}">Registrar</a>
                        <a href="{{ route('admin.evaluaciones') }}">Administrar</a>
                        <a href="{{ route('admin.subirExamen') }}">Importar</a>
                    </div>
                </div>
                <div class="dropdown">
                    <p class="dropdown-toggle" tabindex="0" role="button">Base de datos</p>
                    <div class="dropdown-content">
                        <a href="{{ route('admin.baseDeDatos') }}">Mantenimiento</a>
                    </div>
                </div>
                <div class="dropdown">
                    <p class="dropdown-toggle" tabindex="0" role="button">Usuario</p>
                    <div class="dropdown-content">
                        <a href="{{ route('admin') }}">Inicio</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Salir
                        </a>
                    </div>
                </div>
        </nav>
    </header>
    <main class="content">
        @yield('content') <!-- Aquí se insertará el contenido específico de cada página -->
    </main>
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
    <script>
        const mobileMenu = document.getElementById("mobile-menu");
        const navbarRight = document.getElementById("navbar-right");
        mobileMenu.addEventListener("click", () => {
            navbarRight.classList.toggle("active");
        });
        const dropdownToggles = document.querySelectorAll(".dropdown-toggle");
        dropdownToggles.forEach((toggle) => {
            toggle.addEventListener("click", (e) => {
                e.stopPropagation();
                const dropdownContent = toggle.nextElementSibling;
                document.querySelectorAll(".dropdown-content").forEach((content) => {
                    if (content !== dropdownContent) {
                        content.style.display = "none";
                    }
                });
                dropdownContent.style.display =
                    dropdownContent.style.display === "block" ? "none" : "block";
            });
        });
        document.addEventListener("click", (e) => {
            if (!e.target.closest(".dropdown")) {
                document.querySelectorAll(".dropdown-content").forEach((content) => {
                    content.style.display = "none";
                });
            }
        });
        const navLinks = document.querySelectorAll(".dropdown-content a");
        navLinks.forEach((link) => {
            link.addEventListener("click", () => {
                navbarRight.classList.remove("active");
            });
        });
    </script>
</body>
</html>
