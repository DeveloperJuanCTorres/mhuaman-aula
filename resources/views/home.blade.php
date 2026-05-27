@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/home.css?v=1993.0.2') }}" rel="stylesheet">
@endpush

@section('content')

@include('partials.navbar')

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid px-4 px-lg-5 py-4">
        <!-- Header Section -->
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="display-6 fw-bold mb-1">¡Bienvenido de nuevo, Alex!</h2>
                <p class="lead text-muted fs-6">Tu progreso de aprendizaje es del 68% este mes.</p>
            </div>
            <div class="d-none d-md-flex align-items-center gap-3">
                <button class="btn btn-light rounded-circle p-2">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <img alt="Avatar" class="rounded-circle border border-primary" height="48" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDuUZqayH-ZsFRWeNJKpGmpOsf6sX0tucYGLtlLPtKPaeSk4CaXlNT_gSmpXyx-Q4g-01bDxtPdQYRGf6YqRfY9wpmnCwjGtTz9-RL6JPk3Ws_NHxvgL56TiWp9DhZjD-EhT-qaYd3cCOjmWWfFB8sYUqzaCEoRlBiArjJErQ0thrTNb-ASfFLQqdcwJy0iB-_ing7NG246GhTCs0yu67sbQtG0_j9KAKSL-4FY0UmQO5YVWPyrbKB6_cP8SC6uK72IfQGZA8L6WoY" width="48" />
            </div>
            <div class="d-md-none">
                <button class="btn btn-light rounded-circle p-2">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
            </div>
        </header>
        <!-- Featured Course Section -->
        <section class="mb-5">
            <h3 class="fs-4 mb-4">Continuar Aprendiendo</h3>
            <div class="premium-card featured-card p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-4">
                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm">
                            <img alt="Course" class="object-fit-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxEgRdnQEcgdwQPEO7xT3F7TQrqw1AW3_rf1ZyuL4OPaVNg9W3dHjimjbIRfgW8wxEq8-4xZx73W2ZuMy18JPPIAJUk95mLufetVT3MlBk-atCmwZRMQUoxKgT5uypGAsHgCREx5lLMpuh4ugSLdTMaU7AfZ-PmeOQsPtM9r66DkIRKUQbQHeUGB46LOJjS28FGpr2Zyx2vRGyBf8Rmx8B-ceEY8W-hH_vKby1lHrGa8SnY25RIL0VsUlpie0Ruup-jRWjvU39ZXc" />
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="mb-2">
                            <span class="badge rounded-pill bg-light text-primary border me-2">Módulo Actual</span>
                            <span class="small text-muted">• 45 min restantes</span>
                        </div>
                        <h4 class="h3 mb-3">Arquitectura Avanzada de Ciberseguridad para Fintech</h4>
                        <p class="text-muted mb-4">Profundiza en el cifrado de múltiples capas y los marcos de cumplimiento normativo para aplicaciones financieras modernas.</p>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small fw-bold mb-2">
                                <span>Módulo 4: Protocolos de Cifrado</span>
                                <span>75%</span>
                            </div>
                            <div class="progress">
                                <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="75" class="progress-bar" role="progressbar" style="width: 75%"></div>
                            </div>
                        </div>
                        <a href="{{ route('cursodetalle') }}"
                        class="btn btn-primary d-flex align-items-center gap-2">

                            Reanudar Lección

                            <span class="material-symbols-outlined">play_circle</span>

                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Webinars Section -->
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fs-4 mb-0">Próximos Webinars</h3>
                <a class="text-primary text-decoration-none small fw-bold" href="#">Ver Calendario</a>
            </div>
            <div class="row g-4">
                <!-- Webinar 1 -->
                <div class="col-md-6">
                    <div class="premium-card h-100 featured-card">
                        <div class="position-relative">
                            <img alt="Webinar IA" class="card-img-top object-fit-cover" height="200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLHQmwYJFzmZI5B9oPd4tQgUWCSaWIXv9s0pZIR8dAlrj0nINvX1h1n4Mu0-LRqBK6yfIe8-kVas-yDCNnMqrwGEb5uWkgtZ1un9JsHUPeuNpfFt_1SpxRA970dj8zJthU06p-1R6RgvWeTzJmjSbDMpl_NpWNWGK4IeaxewJL_DSqU38lBwEP_-DFKT9icNw5a2LfLAAf3Dvfz0JU9vAA9f_-LWwkCKdm7SB-uNNssmQZLlut8i-xqv-0Jbhv1nr4OcIukdaN8CI" />
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge badge-live px-3 py-2 rounded-pill shadow-sm">
                                    <span class="dot-live"></span>
                                    EN VIVO
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="h5 mb-1">Estrategias de IA en la Empresa</h5>
                            <p class="small text-muted mb-4">Dr. Marcus Huaman</p>
                            <div class="mt-auto">
                                <div class="d-flex align-items-center gap-2 text-muted mb-4 small">
                                    <span class="material-symbols-outlined fs-6">calendar_today</span>
                                    <span>Mañana, 10:00 AM</span>
                                </div>
                                <button class="btn btn-primary w-100 py-2">Inscribirme</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Webinar 2 -->
                <div class="col-md-6">
                    <div class="premium-card h-100" style="border-top: 4px solid #adc7ff;">
                        <div class="position-relative">
                            <img alt="Data Architecture" class="card-img-top object-fit-cover" height="200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxJhZis9bohEblbX7Xh7xRiS62Cdk0b46LTwrmSsuSSvQ0AJ-fD8puYu0hA_l9cvunUO_r1Y7p4d0XVQrulc2LnBv6O_dUK7vFDt1RfDv5EkUl8VSZNsR-qVnwMl40XaR5MvtYL2WlmSHUVsJk_4mjO9jPOHiIsfvdDZi6hOAoyDqSPY5Fu2TWsCW9FcAjVR0p9RSD6PePsrdml6vJQNOIMKoWhy__faaJnOsEmgoTrwwR8Bke5ichRmcitCX8xrju3vbTrj3UqjQ" />
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge badge-live px-3 py-2 rounded-pill shadow-sm">Webinar</span>
                            </div>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="h5 mb-1">Arquitectura de Datos para 2024</h5>
                            <p class="small text-muted mb-4">Ing. Sarah Jenkins</p>
                            <div class="mt-auto">
                                <div class="d-flex align-items-center gap-2 text-muted mb-4 small">
                                    <span class="material-symbols-outlined fs-6">calendar_today</span>
                                    <span>Jueves 24 Oct, 03:00 PM</span>
                                </div>
                                <button class="btn btn-outline-primary w-100 py-2">Inscribirme</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- My Courses Section -->
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fs-4 mb-0">Mis Cursos</h3>
                <a class="text-primary text-decoration-none small fw-bold" href="#">Ver Todos los Cursos</a>
            </div>
            <div class="row g-4">
                <!-- Course 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="premium-card h-100" style="border-top: 4px solid var(--tertiary-color);">
                        <img alt="Analysis" class="card-img-top object-fit-cover" height="180" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCqopzCuSWb6IBmh2gDK1R9IYZV5KhGgOrgfle5oIde-46JYX9QqPUGlDRgu91lM9qxcUpUUrl3ZCBP2kY1sgy4GVGShMcIO7VovYdhJpIb2CL0npSaO1SoWiqpaG9CWfQkGE8BReBzrN73mLyhDOpRonU4nYfxEhdrSLK4bz1k9z1eSz0QFN_a7KCByYMvcrQo5dhJ4sVyq7P1YyOhZ9BTWWq0GnjsyH4KxyIpyM2gg5_s5QfGDKedbwZ6GcGW3Y5yjoaOBww5PgI" />
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="h6 fw-bold mb-1">Análisis Estratégico de Negocios</h5>
                            <p class="small text-muted mb-4">Prof. Helena Richards</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between small mb-2">
                                    <span class="text-muted">Progreso</span>
                                    <span class="text-primary">40%</span>
                                </div>
                                <div class="progress mb-4">
                                    <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="40" class="progress-bar" role="progressbar" style="width: 40%"></div>
                                </div>
                                <button class="btn btn-outline-primary w-100 btn-sm py-2">Continuar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Course 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="premium-card h-100" style="border-top: 4px solid #adc7ff;">
                        <img alt="Cloud" class="card-img-top object-fit-cover" height="180" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8FUw9SxTqNm61pKWD3zk6Qel6e_kKCaGt1L4k6QOtPLjfFLMou0dzYlwlE-zBlrbEx5ZZg3BIjRrJpG1L5_BEwNZEHfckexcVP_-Qx6VXmWym2YXXRBJA1-pyagMCdYD-99cwrE1Pl_vwUVFeDkcWLBkn8JjZaK0py0Kqz_WVnFEIIfEwoP_x-A4OL3yd5nGzaY8ZH8kry7f3y66p8qt_D_Z5f8pTa0B8KR4D9wZRQogTjTXhHh2Fe1lJMMwfOgc6BtcaR7zoBXo" />
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="h6 fw-bold mb-1">Desarrollo Full-Stack en la Nube</h5>
                            <p class="small text-muted mb-4">Dr. Marcus Thorne</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between small mb-2">
                                    <span class="text-muted">Progreso</span>
                                    <span class="text-primary">15%</span>
                                </div>
                                <div class="progress mb-4">
                                    <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="15" class="progress-bar" role="progressbar" style="width: 15%"></div>
                                </div>
                                <button class="btn btn-outline-primary w-100 btn-sm py-2">Continuar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Course 3 (Completed) -->
                <div class="col-lg-4 col-md-6">
                    <div class="premium-card h-100 opacity-75" style="border-top: 4px solid #cba72f;">
                        <div class="position-relative">
                            <img alt="Leadership" class="card-img-top object-fit-cover" height="180" src="https://lh3.googleusercontent.com/aida-public/AB6AXuApddDkH4S22UTji19Ncorvv_a5GhDbDjWuGks_aa8Bae0PJqKgpCg-q9XebL0W7puV1F0TMNAT1oivDvFh-fDWupW5gVK50yQHiPimztisW3VZQeuSZcq5vRnwp0uhRKiQUSxS1qYBgzuZrGMlcTAHXl04L74e_yZ9X2QQXMM4S1J3jcIlMw_SWGRw6tldBDz-IZDy_EAtOablaRNaV2sAxlr3wbeVjryhIwk5MJA5syQJUVd2KnSs47bZpXFtqkh8XE19296gKZg" />
                            <div class="position-absolute top-50 start-50 translate-middle w-100 text-center">
                                <span class="badge bg-white text-dark py-2 px-3 rounded-pill shadow-sm">
                                    <span class="material-symbols-outlined text-warning fs-6 me-1" style="font-variation-settings: 'FILL' 1;">verified</span>
                                    COMPLETADO
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="h6 fw-bold mb-1">Liderazgo Digital e Innovación</h5>
                            <p class="small text-muted mb-4">Sarah Jenkins, CEO</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between small mb-2">
                                    <span class="text-muted">Progreso</span>
                                    <span class="fw-bold" style="color: #735c00;">100%</span>
                                </div>
                                <div class="progress mb-4">
                                    <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="100" class="progress-bar" role="progressbar" style="width: 100%; background-color: #cba72f;"></div>
                                </div>
                                <button class="btn btn-light w-100 btn-sm py-2 d-flex align-items-center justify-content-center gap-2">
                                    <span class="material-symbols-outlined fs-6">description</span>
                                    Ver Certificado
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
   @include('partials.footer')
</div>

@endsection


