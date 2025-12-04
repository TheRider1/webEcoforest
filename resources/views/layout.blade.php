<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ecoforest Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f9f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #212529;
        }

        footer {
            background: #145a32;
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: auto;
        }

        /* NAVBAR */
        .navbar {
            background-color: #145a32 !important;
        }

        .navbar-nav .nav-link {
            color: #dfeee4 !important;
            font-size: 17px;
            padding: 10px 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            background: white !important;
            color: #145a32 !important;
        }

        /* BOTÓN INICIAR SESIÓN */
        .btn-login {
            background: white;
            color: #145a32 !important;
            border-radius: 8px;
            padding: 8px 15px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #dffce4 !important;
        }

        /* Imágenes de perfiles */
        .team-img {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #28a745;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .team-img:hover {
            transform: scale(1.05);
        }

        /* ===================== */
        /*        MODO OSCURO    */
        /* ===================== */
        body.dark-mode {
            background-color: #121212;
            color: #f5f5f5;
        }

        body.dark-mode .navbar {
            background-color: #0b301c !important;
        }

        body.dark-mode .navbar-brand span {
            color: #f5f5f5 !important;
        }

        body.dark-mode .navbar-nav .nav-link {
            color: #e0f2e9 !important;
        }

        body.dark-mode .navbar-nav .nav-link:hover {
            background: #f5f5f5 !important;
            color: #145a32 !important;
        }

        body.dark-mode .btn-login {
            background: #f5f5f5;
            color: #145a32 !important;
        }

        body.dark-mode .btn-login:hover {
            background: #d0f0da !important;
        }

        body.dark-mode .card {
            background-color: #1e1e1e;
            color: #f5f5f5;
            border-color: #2e7d32;
        }

        body.dark-mode footer {
            background: #0b301c;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select,
        body.dark-mode textarea {
            background-color: #2b2b2b;
            color: #f5f5f5;
            border-color: #555;
        }

        body.dark-mode .form-control::placeholder,
        body.dark-mode textarea::placeholder {
            color: #aaa;
        }

        body.dark-mode .table {
            color: #f5f5f5;
        }

        body.dark-mode .table thead {
            background-color: #2b2b2b;
        }

        /* 🔹 texto gris más claro en modo oscuro */
        body.dark-mode .text-muted {
            color: #b0bec5 !important;
        }

        /* enlaces normales en oscuro un poco más claros */
        body.dark-mode a:not(.btn):not(.nav-link) {
            color: #80cbc4;
        }
    </style>

</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="/images/logo.png" alt="logo" style="height:40px; margin-right:10px;">
            <span class="text-white">Ecoforest</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link">Inicio</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('informacion') }}" class="nav-link">Información</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('contacto') }}" class="nav-link">Contacto</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('ayuda') }}" class="nav-link">Ayuda</a>
                </li>
                <li class="nav-item">
    <a href="{{ route('app.download') }}" class="nav-link">Descargar App</a>
</li>

              
                @if(session('firebase_uid'))
    <li class="nav-item">
        <a href="{{ route('chat') }}" class="nav-link">Chat</a>
    </li>
@endif


                {{-- Dashboard solo para admins/profes (rol 0 o 1) --}}
                @php
                    $role = session('firebase_role');
                @endphp

                @if($role === 0 || $role === 1 || $role === '0' || $role === '1')
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                    </li>
                @endif

                {{-- Estado de sesión: usuario dentro / login --}}
                @if(session('firebase_uid'))
                    <li class="nav-item ms-3">
                        <span class="nav-link disabled" style="opacity:.9;">
                            Hola, {{ session('firebase_name') ?? 'usuario' }}
                        </span>
                    </li>

                    <li class="nav-item ms-2">
                        <a href="{{ route('mi.perfil') }}" class="btn btn-outline-light btn-sm">
                            Mi perfil
                        </a>
                    </li>

                    <li class="nav-item ms-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-danger btn-sm" type="submit">
                                Cerrar sesión
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item ms-2">
                        <a href="{{ route('login') }}" class="btn btn-login">Iniciar sesión</a>
                    </li>
                @endif

                {{-- Botón modo oscuro --}}
                <li class="nav-item ms-3">
                    <button id="themeToggle" type="button" class="btn btn-outline-light btn-sm">
                        Modo oscuro
                    </button>
                </li>

            </ul>
        </div>
    </div>
</nav>

{{-- CONTENIDO --}}
<div class="container mt-4">
    @yield('content')
</div>

{{-- FOOTER --}}
<footer>
    © {{ date('Y') }} Ecoforest — Todos los derechos reservados
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const body   = document.body;
    const button = document.getElementById('themeToggle');

    // Leer tema guardado
    const saved = localStorage.getItem('theme');
    if (saved === 'dark') {
        body.classList.add('dark-mode');
    }

    function updateButtonText() {
        if (body.classList.contains('dark-mode')) {
            button.textContent = 'Modo claro';
        } else {
            button.textContent = 'Modo oscuro';
        }
    }

    updateButtonText();

    button.addEventListener('click', function () {
        body.classList.toggle('dark-mode');
        localStorage.setItem('theme', body.classList.contains('dark-mode') ? 'dark' : 'light');
        updateButtonText();
    });
});
</script>

</body>
</html>
