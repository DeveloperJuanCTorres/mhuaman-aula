@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/home.css?v=1993.0.2') }}" rel="stylesheet">
@endpush

@section('content')

@include('partials.navbar')


<!-- Main Content -->
<div class="main-content">
    <!-- Header -->
    <header class="glass-header sticky-top py-3">
        <div class="container-fluid px-4 px-lg-5">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn d-lg-none p-2" onclick="toggleSidebar()">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <h2 class="h3 mb-0 text-dark fw-bold">Perfil de Usuario</h2>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-link p-2 text-muted rounded-circle bg-light bg-opacity-50">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
                    <button class="btn btn-link p-2 text-muted rounded-circle bg-light bg-opacity-50">
                        <span class="material-symbols-outlined">help</span>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <div class="container-fluid px-4 px-lg-5 py-4">
        <!-- Hero Section -->
        <section class="premium-card1 p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-md-auto text-center">
                    <div class="profile-img-container mx-auto">
                        <img alt="Avatar" class="profile-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYIbLy5T6KnwBnPBR_3_rLwTkhMQHsk4jDlhhWJNVFlRq59bVvAVoogEtQ7FgYvj-sydfdIZkz-HHMM3Nl3NPcITH6kX3yYPDlOdS94EQvwAtH_tAdrHiEHbvyTS7-e_dv1t2tu3HUo1W-Xx84xwBeqNo3yE4ctXVWeP78t0c0oLX0cdYq_-aED-KbbwK8Fc5NskbZLL1OZ8JUXQcqNTeWqC55eR5vyk_PoD-ek6x5ZRgO4OH_mCE98EhTBN__R7HAxuj47n6qdgk" />
                        <button class="btn edit-badge p-0 border-0">
                            <span class="material-symbols-outlined fs-6">edit</span>
                        </button>
                    </div>
                </div>
                <div class="col-12 col-md text-center text-md-start">
                    <div class="d-flex flex-column flex-md-row align-items-center gap-2 mb-2">
                        <h3 class="mb-0 h4">Mateo Huaman</h3>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: var(--secondary-fixed); color: var(--on-secondary-fixed); font-size: 12px;">
                            Estudiante Senior
                        </span>
                    </div>
                    <p class="text-muted mb-0 mx-auto mx-md-0" style="max-width: 600px;">
                        Diseñador de Productos y Aprendiz Continuo. Actualmente dominando Arquitectura de Sistemas Avanzada y Principios de Liderazgo Global. Miembro desde enero de 2023.
                    </p>
                </div>
                <div class="col-12 col-md-auto">
                    <div class="d-flex justify-content-center gap-3">
                        <div class="stat-box">
                            <p class="h4 mb-0 text-primary fw-bold">12</p>
                            <small class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 1px;">Cursos</small>
                        </div>
                        <div class="stat-box">
                            <p class="h4 mb-0 text-primary fw-bold">8</p>
                            <small class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 1px;">Certificados</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Main Grid -->
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-12 col-lg-7">
                <!-- Personal Info -->
                <div class="premium-card1">
                    <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                        <h4 class="h5 mb-0 fw-bold">Información Personal</h4>
                        <button class="btn btn-link p-0 text-decoration-none fw-semibold" style="color: var(--secondary); font-size: 14px;">Editar Todo</button>
                    </div>
                    <div class="p-4 p-md-5">
                        <form class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Nombre Completo</label>
                                <input class="form-control custom-input" type="text" value="Mateo Huaman" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Correo Electrónico</label>
                                <input class="form-control custom-input" type="email" value="mateo.huaman@premium.edu" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Teléfono</label>
                                <input class="form-control custom-input" type="tel" value="+1 (555) 000-1234" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Ubicación</label>
                                <input class="form-control custom-input" type="text" value="San Francisco, CA" />
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Bio</label>
                                <textarea class="form-control custom-input" rows="3">Apasionado por la tecnología educativa y la creación de productos escalables para la próxima generación de estudiantes globales.</textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button class="btn btn-primary btn-primary-custom w-100 w-md-auto" type="submit">Guardar Cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Account Settings -->
                <div class="premium-card1">
                    <div class="p-4 border-bottom">
                        <h4 class="h5 mb-0 fw-bold">Ajustes de Cuenta</h4>
                    </div>
                    <div class="p-4 p-md-5">
                        <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                            <div>
                                <p class="fw-bold mb-0">Autenticación de Dos Factores</p>
                                <small class="text-muted">Añade una capa extra de seguridad a tu cuenta.</small>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input checked="" class="form-check-input" style="cursor: pointer;" type="checkbox" />
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                            <div>
                                <p class="fw-bold mb-0">Visibilidad del Perfil</p>
                                <small class="text-muted">Controla quién puede ver tus certificados y progreso.</small>
                            </div>
                            <select class="form-select border-0 bg-light w-auto fw-semibold" style="font-size: 14px;">
                                <option>Público</option>
                                <option>Privado</option>
                                <option>Solo Institución</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-3">
                            <div>
                                <p class="fw-bold mb-0">Notificaciones por Correo</p>
                                <small class="text-muted">Resúmenes diarios de cursos y actualizaciones.</small>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input" style="cursor: pointer;" type="checkbox" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Column -->
            <div class="col-12 col-lg-5">
                <div class="premium-card1 sticky-lg-top" style="top: 100px; z-index: 10;">
                    <div class="gold-bar"></div>
                    <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                        <h4 class="h5 mb-0 fw-bold">Mis Certificados</h4>
                        <span class="material-symbols-outlined text-secondary" style="cursor: pointer;">open_in_new</span>
                    </div>
                    <div class="p-4 d-flex flex-column gap-3">
                        <!-- Cert Card 1 -->
                        <div class="cert-card">
                            <div class="d-flex gap-3">
                                <div class="icon-container" style="background-color: var(--primary); color: white;">
                                    <span class="material-symbols-outlined fs-2" style="font-variation-settings: 'FILL' 1;">verified</span>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="fw-bold mb-1" style="font-size: 15px;">Estrategia de IA Avanzada</p>
                                    <p class="text-muted mb-2" style="font-size: 13px;">Emitido Oct 2023</p>
                                    <div class="d-flex gap-2 align-items-center">
                                        <span class="badge" style="background-color: rgba(0,89,187,0.1); color: var(--secondary); font-size: 11px;">Nota: A+</span>
                                        <small class="text-muted" style="font-size: 11px;">ID: MH-99231</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Cert Card 2 -->
                        <div class="cert-card">
                            <div class="d-flex gap-3">
                                <div class="icon-container" style="background-color: var(--secondary-container); color: white;">
                                    <span class="material-symbols-outlined fs-2" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="fw-bold mb-1" style="font-size: 15px;">Masterclass de UI/UX</p>
                                    <p class="text-muted mb-2" style="font-size: 13px;">Emitido Ago 2023</p>
                                    <div class="d-flex gap-2 align-items-center">
                                        <span class="badge" style="background-color: rgba(0,89,187,0.1); color: var(--secondary); font-size: 11px;">Nota: A</span>
                                        <small class="text-muted" style="font-size: 11px;">ID: MH-88120</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Cert Card 3 -->
                        <div class="cert-card">
                            <div class="d-flex gap-3">
                                <div class="icon-container" style="background-color: #cba72f; color: white;">
                                    <span class="material-symbols-outlined fs-2" style="font-variation-settings: 'FILL' 1;">military_tech</span>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="fw-bold mb-1" style="font-size: 15px;">Liderazgo Corporativo</p>
                                    <p class="text-muted mb-2" style="font-size: 13px;">Emitido May 2023</p>
                                    <div class="d-flex gap-2 align-items-center">
                                        <span class="badge" style="background-color: rgba(0,89,187,0.1); color: var(--secondary); font-size: 11px;">Nota: B+</span>
                                        <small class="text-muted" style="font-size: 11px;">ID: MH-77452</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-outline-secondary w-100 py-3 fw-bold border-2" style="border-style: dashed; border-radius: 12px; font-size: 14px;">
                            Ver los 8 Certificados
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('mobile-sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');

        if (sidebar.classList.contains('show')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }
</script>
@endsection



<style>
   


    
</style>