<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-desktop"></i>
            <div class="logo-text">
                <span class="main-logo">{{ $global_config['site_name'] ?? 'LabInventory' }}</span>
                <span class="sub-logo">{{ $global_config['institution_name'] ?? 'Sistema de Inventarios' }}</span>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a>
        </div>

        <div class="nav-section">
            <span>MI CUENTA</span>
            <div class="nav-item {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                <a href="{{ route('profile.index') }}"><i class="fas fa-user-circle"></i> Datos Personales</a>
            </div>
            <div class="nav-item {{ request()->routeIs('profile.password') ? 'active' : '' }}">
                <a href="{{ route('profile.password') }}"><i class="fas fa-shield-alt"></i> Seguridad</a>
            </div>
        </div>

        <div class="nav-section">
            <span>INVENTARIO</span>
            <div class="nav-item {{ request()->routeIs('equipos.*') ? 'active' : '' }}">
                <a href="{{ route('equipos.index') }}"><i class="fas fa-laptop"></i> Equipos</a>
            </div>
            <div class="nav-item {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                <a href="{{ route('categorias.index') }}"><i class="fas fa-tags"></i> Categorías</a>
            </div>
            <div class="nav-item {{ request()->routeIs('ubicaciones.*') ? 'active' : '' }}">
                <a href="{{ route('ubicaciones.index') }}"><i class="fas fa-map-marker-alt"></i> Ubicaciones</a>
            </div>
            <div class="nav-item {{ request()->routeIs('marcas.*') ? 'active' : '' }}">
                <a href="{{ route('marcas.index') }}"><i class="fas fa-bookmark"></i> Marcas</a>
            </div>
            <div class="nav-item {{ request()->routeIs('modelos.*') ? 'active' : '' }}">
                <a href="{{ route('modelos.index') }}"><i class="fas fa-barcode"></i> Modelos</a>
            </div>
            <div class="nav-item {{ request()->routeIs('estados.*') ? 'active' : '' }}">
                <a href="{{ route('estados.index') }}"><i class="fas fa-toggle-on"></i> Estados</a>
            </div>
        </div>

        @can('mantenimientos.view')
        <div class="nav-section">
            <span>MANTENIMIENTO</span>
            <div class="nav-item {{ request()->routeIs('mantenimientos.index') ? 'active' : '' }}">
                <a href="{{ route('mantenimientos.index') }}"><i class="fas fa-tools"></i> Mantenimientos</a>
            </div>
            <div class="nav-item {{ request()->routeIs('mantenimientos.historial') ? 'active' : '' }}">
                <a href="{{ route('mantenimientos.historial') }}"><i class="fas fa-history"></i> Historial</a>
            </div>
        </div>
        @endcan

        <div class="nav-section">
            <span>REPORTES</span>
            <div class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                <a href="{{ route('reportes.index') }}"><i class="fas fa-chart-bar"></i> Reportes</a>
            </div>

        </div>

        @can('users.manage')
        <div class="nav-section">
            <span>ADMINISTRACIÓN</span>
            <div class="nav-item {{ request()->routeIs('contactos.*') ? 'active' : '' }}">
                <a href="{{ route('contactos.index') }}"><i class="fas fa-envelope"></i> Mensajes</a>
            </div>
            <div class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}"><i class="fas fa-user-friends"></i> Usuarios</a>
            </div>
            <div class="nav-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                <a href="{{ route('roles.index') }}"><i class="fas fa-user-shield"></i> Roles</a>
            </div>
            <div class="nav-item {{ request()->routeIs('configuracion.*') ? 'active' : '' }}">
                <a href="{{ route('configuracion.index') }}"><i class="fas fa-cog"></i> Configuración</a>
            </div>
        </div>
        @endcan
    </nav>

</aside>
