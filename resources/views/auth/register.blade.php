@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/register.css?v=1993.0.2') }}" rel="stylesheet">
@endpush

@section('content')
<!-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> -->



<div class="flex-grow-1 d-flex align-items-center py-5">
    <div class="container py-4">
        <div class="row align-items-center justify-content-center g-5">
            <!-- Text Content Section -->
            <div class="col-lg-6 d-none d-lg-block pe-5">
                <div class="d-flex align-items-center mb-4">
                    <img src="{{asset('images/isotipo1.png')}}" alt="Logo" width="100" class="me-2">
                    <h1 class="h3 mb-0 text-dark">M HUAMAN</h1>
                </div>
                <h2 class="display-5 mb-4 text-dark">Comience su Camino hacia la <span class="text-primary" style="color: var(--secondary) !important;">Excelencia</span> Global</h2>
                <p class="lead text-muted mb-5">
                    Únase a una comunidad de élite. Acceda a certificaciones de clase mundial y avance en su carrera con el líder en EdTech para el crecimiento profesional.
                </p>
                <div class="vstack gap-3 mt-4">
                    <div class="feature-card p-3 d-flex align-items-center premium-shadow">
                        <span class="material-symbols-outlined text-primary me-3" style="font-variation-settings: 'FILL' 1; color: var(--secondary) !important;">verified</span>
                        <span class="fw-bold">Certificaciones Reconocidas por la Industria</span>
                    </div>
                    <div class="feature-card p-3 d-flex align-items-center premium-shadow">
                        <span class="material-symbols-outlined text-primary me-3" style="font-variation-settings: 'FILL' 1; color: var(--secondary) !important;">group</span>
                        <span class="fw-bold">Oportunidades de Networking Global</span>
                    </div>
                </div>
            </div>
            <!-- Form Section -->
            <div class="col-lg-5 col-md-8">
                <div class="glass-surface premium-shadow overflow-hidden">
                    <div class="gold-accent"></div>
                    <div class="p-4 p-md-5">
                        <!-- Mobile Logo -->
                        <div class="d-lg-none text-center mb-4">
                            <div class="d-flex justify-content-center align-items-center mb-2">
                                <span class="material-symbols-outlined text-primary fs-2 me-2" style="font-variation-settings: 'FILL' 1; color: var(--secondary) !important;">school</span>
                                <span class="h4 mb-0 fw-bold">M HUAMAN</span>
                            </div>
                        </div>
                        <div class="text-center text-md-start mb-4">
                            <h3 class="h2 mb-2">Crear Cuenta</h3>
                            <p class="text-muted">Eleve su perfil profesional hoy mismo.</p>
                        </div>
                        <form id="registerForm" method="POST" action="{{ route('register') }}">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label small fw-bold text-muted" for="full_name">Nombre Completo</label>
                                <div class="input-group-custom">
                                    <span class="material-symbols-outlined">person</span>
                                    <input class="form-control form-control-custom"
                                            type="text"
                                            id="full_name"
                                            name="name"
                                            placeholder="Ej. Juan Pérez"
                                            required>
                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label small fw-bold text-muted" for="email">Correo Electrónico</label>
                                <div class="input-group-custom">
                                    <span class="material-symbols-outlined">mail</span>
                                    <input 
                                        class="form-control form-control-custom"
                                        type="email"
                                        id="email"
                                        name="email"
                                        placeholder="ejemplo@correo.com"
                                        required>
                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Contraseña</label>                                
                                <div class="input-group-custom">
                                    <span class="material-symbols-outlined">lock</span>
                                    <input 
                                        class="form-control form-control-custom"
                                        type="password"
                                        id="password"
                                        name="password"
                                        placeholder="••••••••"
                                        required>
                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Confirmar contraseña</label>
                                <div class="input-group-custom">
                                    <span class="material-symbols-outlined">verified_user</span>
                                    <input 
                                        class="form-control form-control-custom"
                                        type="password"
                                        id="password_confirm"
                                        name="password_confirmation"
                                        placeholder="••••••••"
                                        required>

                                </div>

                            </div>

                            <button
                                class="btn btn-primary-custom w-100 text-white border-0 shadow-sm mb-4"
                                type="submit">

                                CREAR CUENTA

                            </button>

                        </form>
                        
                        <!-- <div class="divider mb-4">O REGÍSTRATE CON</div>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <button class="btn social-btn w-100 d-flex align-items-center justify-content-center">
                                    <svg class="me-2" height="18" viewbox="0 0 24 24" width="18">
                                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
                                    </svg>
                                    Google
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn social-btn w-100 d-flex align-items-center justify-content-center">
                                    <svg class="me-2" fill="currentColor" height="18" viewbox="0 0 24 24" width="18">
                                        <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03 0-1.06.51-2.14 1.18-2.93.769-.91 2.035-1.56 3.013-1.56.07 0 .18.01.27.01.001.01.001.83.001.86zm1.17 4.74c-1.054-.14-2.03.5-2.503.5-.479 0-1.341-.53-2.224-.53-1.154 0-2.349.75-3.028 1.93-1.232 2.13-.31 5.33 1.036 7.29.656.96 1.452 2.02 2.508 2.02 1.034 0 1.423-.63 2.684-.63 1.252 0 1.607.63 2.685.63 1.074 0 1.77-.96 2.422-1.93.758-1.1 1.066-2.21 1.082-2.26-.02-.01-2.12-.81-2.144-3.23-.02-2.02 1.637-2.99 1.722-3.04-.941-1.39-2.404-1.54-2.883-1.54l-.228.02z"></path>
                                    </svg>
                                    Apple
                                </button>
                            </div>
                        </div> -->
                        <div class="text-center mt-2">
                            <p class="small text-muted mb-0">
                                ¿Ya tiene una cuenta? <a class="text-decoration-none fw-bold" href="{{ route('login') }}" style="color: var(--secondary);">Inicie Sesión</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="py-4 border-top bg-white bg-opacity-50 mt-auto">
    <div class="container text-center">
        <p class="small text-muted mb-0">
            © 2026 MH Capacitaciones. Todos los derechos reservados.| Creado por <a href="https://grupotyg.pe/">Grupo TyG</a>
        </p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $("#registerForm").submit(function(e){

        e.preventDefault();

        $.ajax({

            url: "/register",

            type: "POST",

            data: $(this).serialize(),

            headers:{
                'X-Requested-With':'XMLHttpRequest'
            },

            success:function(res){

                Swal.fire({

                    toast:true,
                    position:"top-end",
                    icon:"success",
                    title:res.message,
                    showConfirmButton:false,
                    timer:2500

                });

                setTimeout(function(){

                    location.reload();

                }, 1000);

            },

            error:function(xhr){

                let mensaje="Ocurrió un error.";

                if(xhr.responseJSON && xhr.responseJSON.errors){

                    mensaje=Object.values(xhr.responseJSON.errors)
                    .flat()
                    .join("<br>");

                }

                Swal.fire({

                    icon:"error",
                    title:"No se pudo registrar",
                    html:mensaje

                });

            }

        });

    });
</script>

@endsection