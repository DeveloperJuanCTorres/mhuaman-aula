@extends('layouts.app')
@push('styles')
<link href="{{ asset('css/styles.css?v=1993.0.2') }}" rel="stylesheet">
@endpush

@section('content')

<div class="container-fluid p-0">
    <div class="row g-0 login-container">
        <!-- Left Side: Inspirational Image & Brand Message -->
        <section class="col-lg-6 hero-section d-none d-lg-flex">
            <img alt="Educación Global" class="hero-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXMbMAzz2iDc2TeO32msc8jASyiOm09CPYNYgGHbl1FJse88JDYBQvaeyk9PYkd6G65LZfcayU7t0EuiNBTCrQQFzrgG1JKdwQ51MqWsQy2O1PPuq3Z7thKZurZHHfBI_pNxEkU99chvG6PD5nNJ58t7tdK1z5ViAEjyhGOaplLdN__YcNNV62isiwmh1BZeBvIEvbERpqcykRC9bdQld-nKssfeVZIylii3qvGzBpyd6edZ9fwMuyGX6fO8r-BXcwTnzdX78sjQI" />
            <div class="hero-content">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="brand-icon">
                        <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">school</span>
                    </div>
                    <span class="font-headline h4 m-0 text-white">M HUAMAN</span>
                </div>
                <h1 class="display-4 text-white mb-3">La Arquitectura del Aprendizaje.</h1>
                <p class="lead text-white opacity-75 mb-5">
                    Únete a una comunidad global de profesionales e instituciones dedicadas a la certificación de alto nivel y la entrega de educación innovadora.
                </p>
                <div class="d-flex gap-5">
                    <div>
                        <div class="h3 text-white m-0">50k+</div>
                        <div class="label-custom text-white opacity-75">Alumnos Certificados</div>
                    </div>
                    <div class="stat-divider">
                        <div class="h3 text-white m-0">120+</div>
                        <div class="label-custom text-white opacity-75">Especialidades</div>
                    </div>
                </div>
            </div>
            <!-- Glassmorphism decorative elements -->
            <div class="blur-decoration-1"></div>
            <div class="blur-decoration-2"></div>
        </section>
        <!-- Right Side: Login Form -->
        <section class="col-12 col-lg-6 form-section">
            <div class="form-wrapper">
                <!-- Mobile Logo -->
                <div class="d-lg-none mb-5">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-secondary h1 m-0" style="font-variation-settings: 'FILL' 1;">school</span>
                        <span class="font-headline h3 m-0">M HUAMAN</span>
                    </div>
                </div>
                <div class="mb-5">
                    <h2 class="h2 text-on-surface mb-2">Bienvenido de nuevo</h2>
                    <p class="text-secondary-emphasis">Inicia sesión para acceder a tu aula virtual y plan de estudios.</p>
                </div>

                <!-- Form Section -->
                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    <div class="mb-4">
                        <label class="label-custom d-block" for="email">CORREO ELECTRÓNICO</label>
                        <input class="form-control rounded-3 @error('email') is-invalid @enderror" id="email" name="email"
                            placeholder="nombre@organizacion.com" required autocomplete="email" autofocus type="email"
                            value="{{ old('email') }}" />

                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="label-custom m-0" for="password">CONTRASEÑA</label>
                            <a class="text-secondary-custom small fw-bold" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                        </div>
                        <input class="form-control rounded-3 @error('password') is-invalid @enderror" id="password" name="password"
                            placeholder="••••••••" required="" type="password" required autocomplete="current-password" />


                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="mb-4 form-check">
                        <input class="form-check-input" name="remember" id="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }} />
                        <label class="form-check-label small text-secondary-emphasis" for="remember">Recordar contraseña</label>

                    </div>
                    <button class="btn btn-primary-custom w-100 text-white mb-4" type="submit">
                        Iniciar Sesión
                    </button>
                </form>


                <!-- Footer Sign Up -->
                <div class="mt-5 text-center">
                    <p class="small text-secondary-emphasis">
                        ¿Nuevo en M HUAMAN?
                        <a class="text-secondary-custom fw-bold ms-1" href="{{ route('register') }}">Crear una Cuenta</a>
                    </p>
                </div>
                <!-- Bottom Copyright -->
                <footer class="mt-5 text-center">
                    <p class="small text-muted opacity-50">© 2024 M HUAMAN Academy. Todos los derechos reservados.</p>
                </footer>
            </div>
        </section>
    </div>
</div>


@endsection
