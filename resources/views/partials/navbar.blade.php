<!-- Mobile Nav -->
<div class="mobile-nav">
    <h1 class="fs-4 m-0">M HUAMAN</h1>
    <button class="btn border-0" id="sidebarToggle">
        <span class="material-symbols-outlined">menu</span>
    </button>
</div>
<div class="overlay" id="overlay"></div>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="mb-5">
        <h1 class="fs-4 fw-bold m-0 text-primary">M HUAMAN</h1>
        <p class="small text-muted mb-0">Premium Learning</p>
    </div>
    <nav class="nav flex-column flex-grow-1">
        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <span class="material-symbols-outlined">dashboard</span>
            Panel de Control
        </a>
        <a class="nav-link {{ request()->routeIs('cursos') ? 'active' : '' }}" href="{{ route('cursos') }}">
            <span class="material-symbols-outlined">school</span>
            Mis Cursos
        </a>
        <a class="nav-link {{ request()->routeIs('certificados') ? 'active' : '' }}" href="{{ route('certificados') }}">
            <span class="material-symbols-outlined">verified</span>
            Certificados
        </a>
        <!-- <a class="nav-link" href="#">
            <span class="material-symbols-outlined">mail</span>
            Mensajes
        </a> -->
        <a class="nav-link {{ request()->routeIs('configuracion') ? 'active' : '' }}" href="{{ route('configuracion') }}">
            <span class="material-symbols-outlined">settings</span>
            Configuración
        </a>
    </nav>
    <div class="pro-card">
        <p class="small fw-bold mb-2">PLAN PRO</p>
        <button class="btn btn-primary w-100 btn-sm">Mejora a Pro</button>
    </div>
    <nav class="nav flex-column pt-3 border-top border-secondary-subtle">
        <a class="nav-link" href="#">
            <span class="material-symbols-outlined">contact_support</span>
            Soporte
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100 text-start d-flex align-items-center gap-2">

                <span class="material-symbols-outlined">logout</span>

                Cerrar Sesión

            </button>
        </form>
    </nav>
</aside>