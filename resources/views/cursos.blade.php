@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/home.css?v=1993.0.2') }}" rel="stylesheet">
@endpush

@section('content')

@include('partials.navbar')

<main id="main-content">
    <header class="header-sticky d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-3 p-0" onclick="document.getElementById('sidebar').classList.toggle('active')">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <h2 class="h4 mb-0 fw-semibold">Mis Cursos</h2>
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
        <!-- Bento Stats -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="hero-banner h-100 d-flex flex-column justify-content-center">
                    <h3 class="h2 fw-bold mb-2">Continúa donde lo dejaste</h3>
                    <p class="lead mb-0 opacity-75 fs-6" style="max-width: 500px;">Has completado el 65% de tu ruta de aprendizaje mensual. ¡Sigue así para obtener tu insignia de experto!</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="stats-card">
                    <span class="material-symbols-outlined text-primary mb-2" style="font-size: 48px;">workspace_premium</span>
                    <h4 class="h2 fw-bold mb-1">12</h4>
                    <p class="text-muted mb-0">Certificados Obtenidos</p>
                </div>
            </div>
        </div>
        <!-- Filter Tabs -->
        <div class="d-flex gap-3 mb-4 overflow-x-auto pb-2">
            <button class="filter-btn active">Todos los cursos</button>
            <button class="filter-btn">En progreso</button>
            <button class="filter-btn">Completados</button>
            <button class="filter-btn">Favoritos</button>
        </div>
        <!-- Course Grid -->
        <div class="row g-4">
            <!-- Course 1 -->
            <div class="col-md-6 col-xl-4">
                <div class="card course-card">
                    <div class="premium-accent"></div>
                    <div class="course-img-wrapper">
                        <img alt="React" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDI9WticCdKyGKorf7N9JCadFmSYa2jtfhRUGZz_oEi-kzWD0VaHbdwxB84OD-5sj0_IINUNkG4aKLblZI2gqlfuqTRVbDESMGTKC193YL7AnNmqybXSqxmxQ9sRuPIU_8LRjkAID6M3DsOYGwEa_GT7gbBd8zeIhMMJjVJUfBYz0VXhd0tqmhhPkHk1n4UEefQwUwEWJW5Cl9KAOXog0D0E5yYh5nyOm2UEBpk7lDzvcg1s9Ji5-DVAjti-jvtAqarfB6rlB-Y5XE" />
                        <span class="premium-badge">Premium</span>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-primary small fw-bold text-uppercase mb-2">Web Development</p>
                        <h5 class="fw-bold mb-2">Mastering React &amp; Next.js 14</h5>
                        <p class="text-muted small mb-4">Instructor: Dr. Alejandro Rivera</p>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small fw-bold mb-2">
                                <span>Progreso</span>
                                <span>75%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: 75%"></div>
                            </div>
                        </div>
                        <button class="btn btn-primary-custom w-100 d-flex align-items-center justify-content-center gap-2 text-white">
                            Continuar <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Course 2 -->
            <div class="col-md-6 col-xl-4">
                <div class="card course-card">
                    <div class="premium-accent"></div>
                    <div class="course-img-wrapper">
                        <img alt="Data Science" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCeWoI644yMT9H2izP0zMHPMOzp8aqjkJ3p7N0O3jIDDs9RcM7Eb70M-3UIUlCWRl4LPNiypKNLOCoUO64zZv1htnFF5M5yXetn_BtroPB9e4U3e1zliXOh0NuxLjstwOhR9-KEZ-xBuA0qm-IQIpRY2h4Q9Wht0gESzdIMRlXQtpNDRMtThxn7oAQHhdXe0oIvv1OnCOezsQPrIgDveg2kw2R5ZwRe6cQOHikKrEJjVczzaPRtBIYjDSyGNKOixtjxMqanTCuM4eY" />
                    </div>
                    <div class="card-body p-4">
                        <p class="text-primary small fw-bold text-uppercase mb-2">Data Science</p>
                        <h5 class="fw-bold mb-2">Ciencia de Datos con Python</h5>
                        <p class="text-muted small mb-4">Instructor: Dra. Elena Martínez</p>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small fw-bold mb-2">
                                <span>Progreso</span>
                                <span>32%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: 32%"></div>
                            </div>
                        </div>
                        <button class="btn btn-primary-custom w-100 d-flex align-items-center justify-content-center gap-2 text-white">
                            Continuar <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Course 3 -->
            <div class="col-md-6 col-xl-4">
                <div class="card course-card">
                    <div class="premium-accent"></div>
                    <div class="course-img-wrapper">
                        <img alt="Marketing" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTWKDbHXXcaYqR77sfMSsvd307riU4UEBOznNvZHu9jd-_gtko0ilVIlm83PQGhytuYzZIB5P8oOe7XeOxyz9TSDkiQncyMopUly30bPBi0wsuAsfD1IwOreMvTcD0GcsYDR6b4LcLLY99sowLmKMeN3O8ZnJoDicBhqc0rG7yBzVdJrBLY5O36xewJY1dB6LIwYBApvI1a-TbrNa60CsrWIAI28SQFIEao-NZDaJbiXirbB19nd-jQRVzp1F4Ww2g8qAM_LnbtGU" />
                    </div>
                    <div class="card-body p-4">
                        <p class="text-primary small fw-bold text-uppercase mb-2">Marketing</p>
                        <h5 class="fw-bold mb-2">Marketing Digital Estratégico</h5>
                        <p class="text-muted small mb-4">Instructor: Lic. Roberto Gómez</p>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small fw-bold mb-2">
                                <span>Progreso</span>
                                <span>90%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: 90%"></div>
                            </div>
                        </div>
                        <button class="btn btn-primary-custom w-100 d-flex align-items-center justify-content-center gap-2 text-white">
                            Continuar <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')
</main>



@endsection

