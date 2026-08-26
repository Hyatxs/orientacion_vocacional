<!DOCTYPE html>
<html lang="es">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/alumno.css') }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Aplicación')</title>
    <link rel="stylesheet" href="{{ asset('css/styles_layout_alumno.css') }}">
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="navbar-left">
                <div class="logo-container">
                    <img src="{{ asset('dist/img/escudoHeaderBUAP.png') }}" alt="Logo BUAP">
                </div>
            </div>

            <div class="navbar-center">
                <b>
                    <span style="color: #00c9f0;">O</span>rientación
                    <span style="color: #00c9f0;">V</span>ocaciónal y
                    <span style="color: #00c9f0;">P</span>rofesional
                    <span style="color: #00c9f0;">B</span>UAP
                </b>
            </div>
            <div class="menu-toggle" id="mobile-menu">

                <span class="bar"></span>
            </div>
            <div class="navbar-right" id="navbar-right">

                <div class="dropdown">
                    <p class="dropdown-toggle" tabindex="0" role="button">Usuario</p>
                    <div class="dropdown-content">
                        <a href="{{ route('alumno') }}">Inicio</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>

                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Salir
                        </a>

                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="content">
        @yield('content')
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



    <!-- Al final del body -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
