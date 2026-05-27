@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/cursodetalle.css?v=1993.0.2') }}" rel="stylesheet">
@endpush

@section('content')

<!-- Navegación Superior -->
<nav class="navbar navbar-expand-md sticky-top">
    <div class="container-xl">
        <button class="navbar-toggler border-0 shadow-none me-2" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <a class="navbar-brand font-headline text-dark fw-bold" href="{{ route('home') }}">M HUAMAN</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-md-4 gap-md-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Panel de Control</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('cursos') }}">Cursos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('certificados') }}">Certificados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('configuracion') }}">Configuración</a>
                </li>
            </ul>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-3">
            <button class="btn btn-link text-secondary p-2 rounded-circle">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <button class="btn btn-link text-secondary p-2 rounded-circle d-none d-sm-block">
                <span class="material-symbols-outlined">help</span>
            </button>
            <div class="vr mx-2 d-none d-md-block" style="height: 24px; align-self: center;"></div>
            <div class="d-flex align-items-center gap-2">
                <img alt="Avatar" class="rounded-circle" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7a0u34Jl-U8U742MA_YYxdc8ECmD0LfmLanjFjoMUuNe-4mAY-AbI40ZJo7NDiAr-mwcd2XuzXKhNsIeTSrA_Colge4zQ2DuaGADkEThmNFAKooHXWJdrADgYKxIaKfaDesBzW-vupn4TSFB6QCoDnCCesX2nN1DFw3P9dtQ-F3ZUn-DUh5DAGCMMGE5_z0HyWau18OqUOAKoTzxqOQR9TGXJnHmrGEIKpndk3kGfE2la15NaEnsB24cSF4pdWstw3gEF0-haQNk" style="width: 32px; height: 32px; object-fit: cover;" />
                <span class="d-none d-lg-block text-primary fw-semibold" style="font-size: 0.875rem;">Perfil</span>
            </div>
        </div>
    </div>
</nav>
<div class="container-xl py-4">
    <div class="row g-4">
        <!-- Contenido Izquierdo: Reproductor de Video -->
        <div class="col-lg-8">
            <!-- Migas de Pan -->
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-1" style="font-size: 0.875rem;">
                    <li class="breadcrumb-item"><a class="text-decoration-none text-muted" href="#">Cursos</a></li>
                    <li aria-current="page" class="breadcrumb-item active">Estrategia y Liderazgo en IA</li>
                </ol>
            </nav>
            <h1 class="font-headline h2 mb-4">04. Implementación de Flujos de Trabajo con IA Generativa</h1>
            <!-- Video -->
            <div class="video-container">
                <div class="video-overlay-bar"></div>
                <img alt="Video Thumbnail" class="w-100 h-100 object-fit-cover opacity-75" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCEd2uWvesRPzTVlmQJn-uHpFuSL_9Z3XJzC1pw6QNP30vg5IYhjYHjarD5z6iUXJJwG1u1lg94ZmAutH_eLxM2AdVhGc0H95QM-h3W90Y37Qr-RqG5aZmh_4p1xmSaIud2YjvLfvvLdgQBQGlVMFBwoZ1ebiwFqG1rxNs_CZIJXPavYQ9hH-Bnfn9JzTj51oqRJapWQC0Hfeqe88OqlrvMWOpPa1QlTysPnhJD8C5OScsX2M8P9yYLQZpC46squuTnwjIQJzbj-LQ" />
                <div class="position-absolute top-50 start-50 translate-middle">
                    <button class="play-button">
                        <span class="material-symbols-outlined" style="font-size: 48px; font-variation-settings: 'FILL' 1;">play_arrow</span>
                    </button>
                </div>
                <div class="video-controls">
                    <div class="d-flex align-items-center gap-3 text-white">
                        <span class="material-symbols-outlined">pause</span>
                        <span class="material-symbols-outlined d-none d-sm-block">volume_up</span>
                        <span class="small">12:45 / 45:00</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 text-white">
                        <span class="material-symbols-outlined">settings</span>
                        <span class="material-symbols-outlined">fullscreen</span>
                    </div>
                </div>
            </div>
            <!-- Pestañas -->
            <div class="custom-tabs">
                <a class="tab-item active" href="#">Descripción</a>
                <a class="tab-item" href="#">Recursos</a>
                <a class="tab-item" href="#">Instructor</a>
                <a class="tab-item" href="#">Comunidad</a>
            </div>
            <!-- Descripción del Contenido -->
            <div class="py-4">
                <p class="text-muted lh-lg mb-4">
                    En esta sesión, profundizamos en la implementación práctica de flujos de trabajo de IA generativa dentro de organizaciones a gran escala. Exploramos el equilibrio entre la velocidad de innovación y los protocolos de seguridad, asegurando que su equipo aproveche el poder de los LLM mientras mantiene la integridad de los datos.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-5">
                    <span class="badge-custom">Transformación IA</span>
                    <span class="badge-custom">Flujo Empresarial</span>
                    <span class="badge-custom">Certificado Premium</span>
                </div>
                <!-- Tarjeta del Instructor -->
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center gap-4">
                        <img alt="Instructor" class="rounded-circle" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUbFUxTJYSbq6-l1K_ka1Mdz6iJ26SpRWN5cNv10PgQTRbUYkpmskXp97AJ5C5f4Tj4l6126EAiD0C-kremoBXwD4gM_1UaVJzPKz8UNnHCEzqsbpJWZgH-lmOSiZmtgNfOyK9yS4vx-71qHysPPdhgIKj0B7HjcIMtFd_qfEOsFO71rIZY_4NewkmKDG_azsGFADtIb_CBE3v_uc-y-WGG_TFycXH7pZbVAUqdLRwBdEfJb-f6xMPNdHPfdXHxjH_mYnBtxJ_nxI" style="width: 64px; height: 64px; object-fit: cover;" />
                        <div class="text-center text-sm-start flex-grow-1">
                            <h3 class="h5 fw-bold mb-1">Dr. Marcus Huaman</h3>
                            <p class="text-muted small mb-0">Arquitecto Jefe de IA y Estratega Global</p>
                        </div>
                        <button class="btn btn-outline-primary px-4 fw-bold">Ver Perfil</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contenido Derecho: Sidebar -->
        <div class="col-lg-4">
            <aside class="sticky-top" style="top: 100px; z-index: 10;">
                <div class="course-sidebar">
                    <div class="sidebar-header">
                        <h2 class="h5 fw-bold mb-3">Contenido del Curso</h2>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">42% Completado</span>
                            <span class="text-primary fw-bold">12 / 28 Lecciones</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="42" class="progress-bar bg-primary" role="progressbar" style="width: 42%"></div>
                        </div>
                    </div>
                    <div class="p-3 overflow-auto" style="max-height: 50vh;">
                        <!-- Módulo 1 -->
                        <div class="mb-4">
                            <div class="small fw-bold text-muted text-uppercase tracking-wider mb-2 ps-2">Módulo 01: Fundamentos</div>
                            <div class="d-grid gap-1">
                                <a class="lesson-item active" href="#">
                                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <div class="flex-grow-1">
                                        <div class="small fw-bold text-primary">01. Introducción a la IA</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">12:05</div>
                                    </div>
                                    <span class="material-symbols-outlined small text-muted">play_circle</span>
                                </a>
                                <a class="lesson-item" href="#">
                                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <div class="flex-grow-1">
                                        <div class="small fw-bold">02. Contexto Histórico</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">08:22</div>
                                    </div>
                                    <span class="material-symbols-outlined small text-muted">play_circle</span>
                                </a>
                            </div>
                        </div>
                        <!-- Módulo 2 -->
                        <div class="mb-2">
                            <div class="small fw-bold text-muted text-uppercase tracking-wider mb-2 ps-2">Módulo 02: Flujos Avanzados</div>
                            <div class="d-grid gap-1">
                                <div class="lesson-item bg-light border">
                                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">play_circle</span>
                                    <div class="flex-grow-1">
                                        <div class="small fw-bold">03. Diseño de Arquitecturas de Prompts</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">22:45</div>
                                    </div>
                                    <span class="badge bg-primary text-uppercase" style="font-size: 0.65rem;">Actual</span>
                                </div>
                                <div class="lesson-item">
                                    <span class="material-symbols-outlined text-muted">circle</span>
                                    <div class="flex-grow-1">
                                        <div class="small">04. Flujos de Trabajo con IA</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">45:00</div>
                                    </div>
                                    <span class="material-symbols-outlined small text-muted">lock</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 bg-light border-top text-center">
                        <button class="btn btn-primary w-100 py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                            Siguiente Lección
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </aside>
        </div>
    </div>
    <!-- Sección de Recursos -->
    <section class="mt-5">
        <h2 class="font-headline h3 mb-4">Recursos del Curso</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <span class="material-symbols-outlined">description</span>
                    </div>
                    <h4 class="h6 fw-bold">Plantilla de Flujo de Trabajo.pdf</h4>
                    <p class="small text-muted mb-4">Estructura de IA empresarial lista para su implementación.</p>
                    <a class="text-primary text-decoration-none fw-bold small d-flex align-items-center gap-1" href="#">
                        Descargar <span class="material-symbols-outlined small">download</span>
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <span class="material-symbols-outlined">database</span>
                    </div>
                    <h4 class="h6 fw-bold">Muestra de Conjunto de Datos.csv</h4>
                    <p class="small text-muted mb-4">Datos de entrenamiento para el ajuste de su LLM.</p>
                    <a class="text-primary text-decoration-none fw-bold small d-flex align-items-center gap-1" href="#">
                        Descargar <span class="material-symbols-outlined small">download</span>
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <span class="material-symbols-outlined">article</span>
                    </div>
                    <h4 class="h6 fw-bold">Lista de Lectura Semanal</h4>
                    <p class="small text-muted mb-4">Artículos académicos seleccionados sobre ética en IA.</p>
                    <a class="text-primary text-decoration-none fw-bold small d-flex align-items-center gap-1" href="#">
                        Ver en Línea <span class="material-symbols-outlined small">open_in_new</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

@include('partials.footer')

<style>
    .hover-white:hover {
        color: white !important;
        text-decoration: underline !important;
    }
</style>

@endsection


