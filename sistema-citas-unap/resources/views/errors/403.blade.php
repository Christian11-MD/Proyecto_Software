@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #164e87 0%, #1d63ab 100%);">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: rgba(255, 255, 255, 0.16); letter-spacing: 0.06em;">
                        ACCESO RESTRINGIDO · ERROR 403
                    </span>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px; background-color: rgba(255, 255, 255, 0.15);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">No tienes permisos para acceder a esta sección</h1>
                            <p class="mb-0 opacity-75 small">Servicio Médico Primario - Universidad Nacional del Altiplano</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <div class="alert alert-light border rounded-3 mb-4">
                        <p class="mb-2 text-dark fw-semibold">¿Por qué aparece este mensaje?</p>
                        <p class="mb-0 text-secondary small">
                            Tu cuenta tiene perfil de <strong>{{ ucfirst(auth()->user()->role ?? 'usuario') }}</strong>. Esta sección está reservada exclusivamente para el personal médico o administrativo autorizado.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <a href="javascript:history.back()" class="btn btn-light border px-4 py-2 rounded-3">
                            Regresar atrás
                        </a>
                        <a href="{{ route('home') }}" class="btn text-white px-4 py-2 rounded-3 fw-semibold" style="background-color: #164e87;">
                            Volver al panel principal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
