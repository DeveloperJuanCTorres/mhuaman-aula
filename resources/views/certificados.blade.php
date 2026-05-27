@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/home.css?v=1993.0.2') }}" rel="stylesheet">
@endpush

@section('content')

@include('partials.navbar')

<!-- Main Content -->
<div class="main-content">

    <header class="header-sticky d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-3 p-0" onclick="document.getElementById('sidebar').classList.toggle('active')">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <h2 class="h4 mb-0 fw-semibold">Mis Certificados</h2>
        </div>
        <div class="d-flex align-items-center gap-4">
            <div class="search-container d-none d-md-block">
                <span class="material-symbols-outlined">search</span>
                <input class="form-control search-input" placeholder="Buscar curso..." type="text" />
            </div>
            <button class="btn border-0 p-2 text-muted">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <div class="d-flex align-items-center gap-3 border-start ps-4">
                <img alt="User" class="rounded-circle" height="40" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB8290ZukH2Xm96YTRCnq08rJ92rXSTf911NPfzklb0qFG2bE02DeoliYuPbYxHJR1ZA6idzXVItVQNaM4xCpFzqkLP51TOvOgJSmeoOeem5AOX5pRrYT7fe2xCKVKxi6Mbzm-7HNUyoLuVA1pWO4wByk0q-BnvDbY6SNZrSCdlHeKikh1vVSBPintfFJPUjE3McWETKYT29q0lPh4F-Za4dJQAZfsnUhjYJlaMfg8E2vdjEz2y4HuHK-FM48uaf6u4NxWNplnOwJQ" style="border: 2px solid #d8e2ff;" width="40" />
                <div class="d-none d-sm-block">
                    <p class="small fw-bold mb-0 lh-1">M. Huaman</p>
                    <p class="small text-muted mb-0" style="font-size: 11px;">Premium Member</p>
                </div>
            </div>
        </div>
    </header>
    <div class="container-fluid px-lg-5 py-4 flex-grow-1">
        <!-- Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-elevation p-4 d-flex flex-row align-items-center gap-3">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <span class="material-symbols-outlined">workspace_premium</span>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Certificados Totales</small>
                        <span class="h3 mb-0 fw-bold">12</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-elevation p-4 d-flex flex-row align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <span class="material-symbols-outlined">military_tech</span>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Promedio General</small>
                        <span class="h3 mb-0 fw-bold">9.4/10</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-elevation p-4 d-flex flex-row align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <span class="material-symbols-outlined">calendar_today</span>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Último Logro</small>
                        <span class="h3 mb-0 fw-bold">Oct 2024</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Certificates Grid -->
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-sm-6 col-xl-4">
                <article class="card card-elevation h-100 overflow-hidden">
                    <div class="gold-bar"></div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="cert-icon-bg">
                                <span class="material-symbols-outlined fs-2">psychology</span>
                            </div>
                            <span class="badge-rating">Calificación: 9.8</span>
                        </div>
                        <h5 class="card-title mb-2">Máster en Inteligencia Artificial y Prompt Engineering</h5>
                        <p class="text-muted small mb-4">Emitido el 15 de Octubre, 2024</p>
                        <div class="mt-auto d-flex gap-2">
                            <button class="btn btn-view-pdf flex-grow-1 rounded-3 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined fs-5">picture_as_pdf</span> Ver PDF
                            </button>
                            <button class="btn btn-share-custom rounded-3">
                                <span class="material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
            <!-- Card 2 -->
            <div class="col-sm-6 col-xl-4">
                <article class="card card-elevation h-100 overflow-hidden">
                    <div class="gold-bar"></div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="cert-icon-bg">
                                <span class="material-symbols-outlined fs-2">cloud_done</span>
                            </div>
                            <span class="badge-rating">Calificación: 9.2</span>
                        </div>
                        <h5 class="card-title mb-2">Arquitectura de Microservicios con Spring Cloud</h5>
                        <p class="text-muted small mb-4">Emitido el 02 de Septiembre, 2024</p>
                        <div class="mt-auto d-flex gap-2">
                            <button class="btn btn-view-pdf flex-grow-1 rounded-3 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined fs-5">picture_as_pdf</span> Ver PDF
                            </button>
                            <button class="btn btn-share-custom rounded-3">
                                <span class="material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
            <!-- Card 3 -->
            <div class="col-sm-6 col-xl-4">
                <article class="card card-elevation h-100 overflow-hidden">
                    <div class="gold-bar"></div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="cert-icon-bg">
                                <span class="material-symbols-outlined fs-2">terminal</span>
                            </div>
                            <span class="badge-rating">Calificación: 10.0</span>
                        </div>
                        <h5 class="card-title mb-2">Especialización en React &amp; Next.js Senior</h5>
                        <p class="text-muted small mb-4">Emitido el 20 de Julio, 2024</p>
                        <div class="mt-auto d-flex gap-2">
                            <button class="btn btn-view-pdf flex-grow-1 rounded-3 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined fs-5">picture_as_pdf</span> Ver PDF
                            </button>
                            <button class="btn btn-share-custom rounded-3">
                                <span class="material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
            <!-- Card 4 -->
            <div class="col-sm-6 col-xl-4">
                <article class="card card-elevation h-100 overflow-hidden">
                    <div class="gold-bar"></div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="cert-icon-bg">
                                <span class="material-symbols-outlined fs-2">database</span>
                            </div>
                            <span class="badge-rating">Calificación: 8.9</span>
                        </div>
                        <h5 class="card-title mb-2">Big Data &amp; Data Science for Business Decisions</h5>
                        <p class="text-muted small mb-4">Emitido el 05 de Junio, 2024</p>
                        <div class="mt-auto d-flex gap-2">
                            <button class="btn btn-view-pdf flex-grow-1 rounded-3 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined fs-5">picture_as_pdf</span> Ver PDF
                            </button>
                            <button class="btn btn-share-custom rounded-3">
                                <span class="material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
            <!-- Card 5 -->
            <div class="col-sm-6 col-xl-4">
                <article class="card card-elevation h-100 overflow-hidden">
                    <div class="gold-bar"></div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="cert-icon-bg">
                                <span class="material-symbols-outlined fs-2">security</span>
                            </div>
                            <span class="badge-rating">Calificación: 9.5</span>
                        </div>
                        <h5 class="card-title mb-2">Ciberseguridad Avanzada y Ethical Hacking</h5>
                        <p class="text-muted small mb-4">Emitido el 12 de Abril, 2024</p>
                        <div class="mt-auto d-flex gap-2">
                            <button class="btn btn-view-pdf flex-grow-1 rounded-3 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined fs-5">picture_as_pdf</span> Ver PDF
                            </button>
                            <button class="btn btn-share-custom rounded-3">
                                <span class="material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
            <!-- Card 6 -->
            <div class="col-sm-6 col-xl-4">
                <article class="card card-elevation h-100 overflow-hidden">
                    <div class="gold-bar"></div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="cert-icon-bg">
                                <span class="material-symbols-outlined fs-2">design_services</span>
                            </div>
                            <span class="badge-rating">Calificación: 9.7</span>
                        </div>
                        <h5 class="card-title mb-2">UX/UI Design Systems &amp; Product Strategy</h5>
                        <p class="text-muted small mb-4">Emitido el 30 de Enero, 2024</p>
                        <div class="mt-auto d-flex gap-2">
                            <button class="btn btn-view-pdf flex-grow-1 rounded-3 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined fs-5">picture_as_pdf</span> Ver PDF
                            </button>
                            <button class="btn btn-share-custom rounded-3">
                                <span class="material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
        </div>
        <!-- Banner -->
        <section class="verification-banner">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="mb-3 fw-bold">Verifica tu autenticidad</h2>
                    <p class="lead opacity-75 mb-0">Todos nuestros certificados incluyen un código QR y hash de blockchain único para verificación internacional instantánea por parte de reclutadores y empresas.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <button class="btn btn-light btn-lg px-4 py-3 fw-bold rounded-3 shadow-sm">
                        Ver Portal de Verificación
                    </button>
                </div>
            </div>
        </section>
    </div>

    @include('partials.footer')
</div>


@endsection
