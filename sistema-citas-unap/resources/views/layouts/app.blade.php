<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Servicio Médico Primario | UNA Puno</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            background: #f1f5fb;
            font-family: 'Nunito', sans-serif;
            color: #334155;
        }

        .barra-medica {
            background: #ffffff;
            border-bottom: 1px solid #e5edf5;
            box-shadow: 0 3px 14px rgba(20,45,90,.05);
            padding: 12px 0;
        }

        .marca-medica {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .marca-icono {
            width: 45px;
            height: 45px;
            background: #eaf2fc;
            color: #1d5b96;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            font-size: 24px;
        }

        .marca-texto strong {
            display: block;
            color: #153d70;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .marca-texto small {
            color: #8492a6;
            font-size: 11px;
        }

        .menu-medico .nav-link {
            color: #475569;
            font-size: 14px;
            font-weight: 700;
            padding: 10px 14px;
        }

        .menu-medico .nav-link:hover,
        .menu-medico .nav-link:focus {
            color: #2365ae;
        }

        .usuario-menu {
            color: #153d70 !important;
        }

        .dropdown-menu {
            border: 1px solid #e7edf5;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(20,45,90,.10);
            padding: 7px;
        }

        .dropdown-item {
            border-radius: 7px;
            font-size: 13px;
            padding: 10px 13px;
        }

        .dropdown-item:hover {
            background: #eff6ff;
            color: #153d70;
        }

        .contenido-principal {
            min-height: calc(100vh - 75px);
        }

        @media(max-width: 767px) {
            .marca-texto strong {
                font-size: 14px;
            }
        }
    </style>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo_servicio.jpg') }}">
</head>

<body>
<div id="app">

    <nav class="navbar navbar-expand-md barra-medica">
        <div class="container">

            <a class="marca-medica" href="{{ url('/') }}">
                <div class="marca-icono" style="padding:0; overflow:hidden; background:transparent;"><img src="{{ asset('logo_servicio.jpg') }}" alt="Servicio Médico Primario" style="width:38px; height:38px; object-fit:cover; border-radius:10px; display:block;"></div>

                <div class="marca-texto">
                    <strong>Servicio Médico Primario</strong>
                    <small>Universidad Nacional del Altiplano</small>
                </div>
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false"
                    aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse menu-medico"
                 id="navbarSupportedContent">

                <ul class="navbar-nav me-auto"></ul>

                <ul class="navbar-nav ms-auto">

                    @guest

                        @if(Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    Iniciar sesión
                                </a>
                            </li>
                        @endif

                        @if(Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    Registrarse
                                </a>
                            </li>
                        @endif

                    @else

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('citas.index') }}">
                                Citas médicas
                            </a>
                        </li>
                        {{-- Módulo de pacientes --}}
                        @if(in_array(Auth::user()->role, ['admin', 'medico']))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('pacientes.index') }}">
                                    Pacientes
                                </a>
                            </li>
                        @endif

                        {{-- Ficha personal del estudiante --}}
                        @if(Auth::user()->role === 'estudiante')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('pacientes.ficha.edit') }}">
                                    Mi ficha
                                </a>
                            </li>
                        @endif

                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.usuarios.index') }}">
                                    Usuarios
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">

                            <a id="navbarDropdown"
                               class="nav-link dropdown-toggle usuario-menu"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">

                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end">

                                <div class="px-3 py-2">
                                    <strong>{{ Auth::user()->name }}</strong>
                                    <small class="d-block text-muted">
                                        {{ ucfirst(Auth::user()->role ?? 'Usuario') }}
                                    </small>
                                </div>

                                <div class="dropdown-divider"></div>

                                @if(Auth::user()->role === 'admin')
                                    <a class="dropdown-item" href="{{ route('admin.usuarios.index') }}">
                                        Gestión de usuarios
                                    </a>
                                @endif

                                <a class="dropdown-item"
                                   href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();">
                                    Cerrar sesión
                                </a>

                                <form id="logout-form"
                                      action="{{ route('logout') }}"
                                      method="POST"
                                      class="d-none">
                                    @csrf
                                </form>

                            </div>
                        </li>

                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    <main class="contenido-principal">
        @yield('content')
    </main>

</div>
</body>
</html>



