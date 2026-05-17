<header>
    <nav class="container">
        <a href="{{ url('/') }}" class="logo" style="display: flex; align-items: center; gap: 1rem; text-decoration: none; margin-right: 3rem;">
            <i class="fas fa-desktop" style="font-size: 2.5rem;"></i>
            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                <span style="font-size: 1.8rem; font-weight: 800; line-height: 1;">{{ $global_config['site_name'] ?? 'LabInventory' }}</span>
                <span style="font-size: 1.8rem; font-weight: 800; opacity: 0.8; line-height: 1;">{{ $global_config['institution_name'] ?? 'Sistema de Inventarios' }}</span>
            </div>
        </a>
        <ul class="nav-links" style="margin-top: 1.5rem;">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#caracteristicas">Características</a></li>
            <li><a href="#beneficios">Beneficios</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <li><a href="{{ route('login') }}" class="nav-login-btn">Iniciar Sesión</a></li>
        </ul>
        <button class="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
    <!-- Mobile Menu Overlay -->
    <div class="mobile-nav-overlay">
        <ul class="mobile-nav-links">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#caracteristicas">Características</a></li>
            <li><a href="#beneficios">Beneficios</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <li><a href="{{ route('login') }}">Iniciar Sesión</a></li>
        </ul>
    </div>
</header>
