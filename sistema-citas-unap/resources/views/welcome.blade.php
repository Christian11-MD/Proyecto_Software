<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Servicio Médico Primario - UNA Puno</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            background: #f1f5fb;
            font-family: 'Nunito', sans-serif;
            color: #263f5d;
        }

        .main-navbar {
            background: #ffffff;
            padding: 14px 0;
            box-shadow: 0 3px 14px rgba(20,45,90,.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #153d70;
            text-decoration: none;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            background: #eaf2fd;
            color: #2867a8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: bold;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 800;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #8a98ab;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-login-top {
            background: #153d70;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-login-top:hover {
            background: #0f3059;
            color: white;
        }

        .btn-register-top {
            background: #eef4fb;
            color: #1b4f86;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-register-top:hover {
            background: #dfefff;
            color: #153d70;
        }

        .hero-section {
            margin-top: 40px;
        }

        .hero-box {
            background: linear-gradient(120deg, #153d70, #2d71b8);
            border-radius: 24px;
            padding: 55px 45px;
            color: white;
            box-shadow: 0 14px 35px rgba(21,61,112,.14);
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            color: white;
            font-size: 12px;
            padding: 8px 16px;
            border-radius: 25px;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .hero-text {
            color: #e3efff;
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 28px;
            max-width: 580px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn-hero-primary {
            background: white;
            color: #174b82;
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 800;
            transition: .3s;
        }

        .btn-hero-primary:hover {
            background: #eaf2fd;
            color: #123b70;
            transform: translateY(-2px);
        }

        .btn-hero-secondary {
            background: transparent;
            color: white;
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.7);
            font-weight: 700;
            transition: .3s;
        }

        .btn-hero-secondary:hover {
            background: rgba(255,255,255,.10);
            color: white;
        }

        .hero-side-card {
            background: rgba(255,255,255,.10);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 18px;
            padding: 25px;
            height: 100%;
            backdrop-filter: blur(4px);
        }

        .hero-side-card h5 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .hero-side-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .hero-side-list li {
            margin-bottom: 14px;
            padding-left: 28px;
            position: relative;
            color: #edf5ff;
            line-height: 1.6;
        }

        .hero-side-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            top: 0;
            width: 20px;
            height: 20px;
            background: rgba(255,255,255,.18);
            border-radius: 50%;
            text-align: center;
            line-height: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .section-block {
            margin-top: 55px;
        }

        .section-title {
            color: #153d70;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .section-description {
            color: #7d8b9d;
            margin-bottom: 25px;
        }

        .service-card {
            background: white;
            border-radius: 18px;
            padding: 28px;
            height: 100%;
            border: 1px solid #e6edf5;
            box-shadow: 0 6px 20px rgba(20,45,90,.04);
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 24px rgba(20,45,90,.08);
        }

        .service-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #eaf2fd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 18px;
        }

        .service-card h5 {
            color: #153d70;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .service-card p {
            color: #7d8b9d;
            line-height: 1.8;
            margin: 0;
        }

        .mini-highlight {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 6px 20px rgba(20,45,90,.04);
            border: 1px solid #e6edf5;
            text-align: center;
        }

        .mini-highlight strong {
            display: block;
            font-size: 28px;
            color: #153d70;
            margin-bottom: 6px;
        }

        .mini-highlight span {
            color: #7d8b9d;
            font-size: 14px;
        }

        .footer {
            margin-top: 60px;
            border-top: 1px solid #dde7f1;
            padding: 25px 0 35px;
            text-align: center;
            color: #8391a5;
            font-size: 13px;
        }

        @media (max-width: 991px) {
            .hero-title {
                font-size: 34px;
            }

            .hero-box {
                padding: 40px 28px;
            }

            .hero-side-card {
                margin-top: 25px;
            }
        }

        @media (max-width: 576px) {
            .brand-title {
                font-size: 14px;
            }

            .hero-title {
                font-size: 28px;
            }

            .hero-text {
                font-size: 15px;
            }

            .nav-actions {
                gap: 8px;
            }

            .btn-login-top,
            .btn-register-top {
                padding: 8px 12px;
                font-size: 13px;
            }
        }
    </style>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo_servicio.jpg') }}">
</head>
<body>

    <nav class="main-navbar">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">

            <a href="{{ url('/') }}" class="brand">
                <div class="brand-icon">✚</div>
                <div>
                    <div class="brand-title">Servicio Médico Primario</div>
                    <div class="brand-subtitle">Universidad Nacional del Altiplano</div>
                </div>
            </a>

            <div class="nav-actions">
                @auth
                    <a href="{{ route('home') }}" class="btn-login-top">Ir al panel</a>
                @else
                    <a href="{{ route('login') }}" class="btn-login-top">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn-register-top">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container hero-section">

        <section class="hero-box">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="hero-badge">SERVICIO MÉDICO PRIMARIO - UNA PUNO</span>

                    <h1 class="hero-title">Gestiona tus citas médicas de forma rápida y segura</h1>

                    <p class="hero-text">
                        Solicita atención médica, consulta el estado de tus citas
                        y organiza tu seguimiento desde una sola plataforma web
                        institucional.
                    </p>

                    <div class="hero-actions">
                        @auth
                            <a href="{{ route('home') }}" class="btn-hero-primary">
                                Ir a mi panel →
                            </a>
                            <a href="{{ route('citas.index') }}" class="btn-hero-secondary">
                                Ver mis citas
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-hero-primary">
                                Ingresar al sistema →
                            </a>
                            <a href="{{ route('register') }}" class="btn-hero-secondary">
                                Crear una cuenta
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-side-card">
                        <h5>¿Qué puedes hacer aquí?</h5>
                        <ul class="hero-side-list">
                            <li>Solicitar una cita médica según la especialidad disponible.</li>
                            <li>Consultar el estado de tus solicitudes registradas.</li>
                            <li>Dar seguimiento a tus atenciones dentro del sistema.</li>
                            <li>Acceder a un entorno institucional claro y organizado.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-block">
            <h2 class="section-title">Servicios disponibles</h2>
            <p class="section-description">
                El sistema está orientado a facilitar la gestión de atención médica para estudiantes.
            </p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">📅</div>
                        <h5>Solicitud de citas</h5>
                        <p>
                            Registra una nueva solicitud indicando especialidad,
                            fecha, hora y motivo de la consulta.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">📋</div>
                        <h5>Seguimiento</h5>
                        <p>
                            Visualiza tus solicitudes y revisa si la cita se
                            encuentra pendiente, confirmada, atendida o cancelada.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">🏥</div>
                        <h5>Atención médica</h5>
                        <p>
                            Accede a una plataforma digital orientada al
                            Servicio Médico Primario de la UNA Puno.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        

        <footer class="footer">
            <strong>Servicio Médico Primario - Universidad Nacional del Altiplano</strong>
            <div class="mt-2">
                Sistema de Gestión de Citas Médicas
            </div>
        </footer>

    </main>
</body>
</html>

