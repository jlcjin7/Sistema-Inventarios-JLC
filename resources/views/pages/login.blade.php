@extends('layouts.auth')

@section('title', 'Iniciar sesión - ' . ($global_config['site_name'] ?? 'LabInventory'))

@section('content')
    <div class="login-wrapper">
        <!-- Left Side: Info & Branding -->
        <div class="login-info-side">
            <div class="login-info-content">
                <a href="{{ url('/') }}" class="logo" style="font-size: 2.5rem; margin-bottom: 4rem; text-decoration: none; color: inherit;">
                    <i class="fas fa-desktop"></i>
                    <div class="logo-text" style="display: flex; flex-direction: column; gap: 0;">
                        <span class="main-logo" style="line-height: 1;">{{ $global_config['site_name'] ?? 'LabInventory' }}</span>
                        <span class="sub-logo" style="font-size: 1rem; opacity: 0.8;">{{ $global_config['institution_name'] ?? 'Sistema de Inventarios' }}</span>
                    </div>
                </a>

                <h1>Control total para tu <span>laboratorio de informática</span></h1>
                <p>Gestiona, monitorea y optimiza todos los equipos de computación de tu laboratorio de forma moderna, rápida y segura.</p>
            </div>

            <div class="login-features-bottom">
                <div class="l-feature-item">
                    <i class="fas fa-check-circle"></i>
                    <div class="f-text">
                        <h4>Seguro</h4>
                        <p>Protegemos tu información y la de tu laboratorio.</p>
                    </div>
                </div>
                <div class="l-feature-item">
                    <i class="fas fa-check-circle"></i>
                    <div class="f-text">
                        <h4>Confiable</h4>
                        <p>Información precisa y siempre disponible.</p>
                    </div>
                </div>
                <div class="l-feature-item">
                    <i class="fas fa-cloud"></i>
                    <div class="f-text">
                        <h4>Accesible</h4>
                        <p>Accede al sistema desde tu red local, 24/7.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="login-form-side">
            <div class="login-card">
                <div class="login-icon-box">
                    <i class="fas fa-desktop"></i>
                </div>
                <h2>Iniciar sesión</h2>
                <span class="subtitle">Accede a tu cuenta para continuar</span>

                <form action="{{ route('login') }}" method="POST" class="login-form">
                    @csrf
                    <div class="form-group">
                        <label for="username">Usuario</label>
                        <div class="input-icon-group">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Ingresa tu usuario" required autofocus>
                        </div>
                        @error('username')
                            <span style="color: #ef4444; font-size: 0.8rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="input-icon-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                            <i class="fas fa-eye toggle-password"></i>
                        </div>
                        @error('password')
                            <span style="color: #ef4444; font-size: 0.8rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="login-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember"> Recordarme
                        </label>
                        <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
                    </div>

                    <button type="submit" class="btn-primary-cta btn-login">
                        <i class="fas fa-lock"></i> Iniciar sesión
                    </button>
                </form>

                <div class="auth-notice">
                    <p>Solo para personal autorizado</p>
                    <i class="fas fa-shield-halved"></i>
                </div>
            </div>

            <div class="login-copyright-text">
                &copy; {{ date('Y') }} {{ $global_config['site_name'] ?? 'LabInventory' }}. Todos los derechos reservados.
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelector('.toggle-password').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>
@endpush
