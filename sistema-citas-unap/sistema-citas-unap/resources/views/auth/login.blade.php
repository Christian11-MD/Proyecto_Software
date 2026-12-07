
@extends('layouts.app')

@section('content')

<style>
    .auth-page {
        min-height: 85vh;
        background: #f1f5fb;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 15px;
    }

    .auth-card {
        width: 100%;
        max-width: 460px;
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(20, 45, 90, .09);
    }

    .auth-header {
        background: linear-gradient(120deg, #153d70, #2867a8);
        color: white;
        text-align: center;
        padding: 32px 25px;
    }

    .auth-icon {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .auth-header h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .auth-header p {
        color: #dceaff;
        font-size: 14px;
        margin: 0;
    }

    .auth-body {
        padding: 32px;
    }

    .auth-label {
        color: #263f5d;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .auth-input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #dce3ed;
        border-radius: 10px;
        background: #fbfcfe;
        transition: .3s;
    }

    .auth-input:focus {
        border-color: #2867a8;
        box-shadow: 0 0 0 3px rgba(40, 103, 168, .12);
        outline: none;
    }

    .auth-group {
        margin-bottom: 20px;
    }

    .auth-button {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 10px;
        background: #2867a8;
        color: white;
        font-weight: 600;
        transition: .3s;
    }

    .auth-button:hover {
        background: #153d70;
    }

    .auth-footer {
        text-align: center;
        margin-top: 22px;
        color: #64748b;
        font-size: 14px;
    }

    .auth-footer a {
        color: #2867a8;
        font-weight: 600;
        text-decoration: none;
    }

    .auth-footer a:hover {
        text-decoration: underline;
    }
</style>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-header">
            <div class="auth-icon">✚</div>
            <h2>Bienvenido</h2>
            <p>Servicio Médico Primario - Universidad Nacional del Altiplano</p>
        </div>

        <div class="auth-body">

            <h5 class="mb-4 text-center" style="color:#153d70;">
                Iniciar sesión
            </h5>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="auth-group">
                    <label for="email" class="auth-label">
                        Correo electrónico
                    </label>

                    <input
                        id="email"
                        type="email"
                        class="auth-input @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Ingrese su correo electrónico"
                        required
                        autocomplete="email"
                        autofocus
                    >

                    @error('email')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password" class="auth-label">
                        Contraseña
                    </label>

                    <input
                        id="password"
                        type="password"
                        class="auth-input @error('password') is-invalid @enderror"
                        name="password"
                        placeholder="Ingrese su contraseña"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember"
                        {{ old('remember') ? 'checked' : '' }}
                    >

                    <label class="form-check-label" for="remember">
                        Recordarme
                    </label>
                </div>

                <button type="submit" class="auth-button">
                    Ingresar al sistema →
                </button>

                @if (Route::has('password.request'))
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}"
                           style="color:#2867a8; font-size:14px;">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>
                @endif

            </form>

            @if (Route::has('register'))
                <div class="auth-footer">
                    ¿No tienes una cuenta?
                    <a href="{{ route('register') }}">Regístrate aquí</a>
                </div>
            @endif

        </div>
    </div>
</div>

@endsection
