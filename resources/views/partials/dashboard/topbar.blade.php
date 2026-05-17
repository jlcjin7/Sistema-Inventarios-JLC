<header class="top-header">
    <div class="header-left">
        <button class="menu-toggle"><i class="fas fa-bars"></i></button>
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Buscar equipo, código, serie, ubicación...">
        </div>
    </div>
    <div class="header-right">
        <div class="notifications" style="position: relative; cursor: pointer;" onclick="document.getElementById('notif-dropdown').classList.toggle('show')">
            <i class="far fa-bell"></i>
            @if(Auth::user()->unreadNotifications->count() > 0)
                <span class="badge" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border-radius: 50%; padding: 0.1rem 0.35rem; font-size: 0.7rem;">
                    {{ Auth::user()->unreadNotifications->count() }}
                </span>
            @endif
            
            <div id="notif-dropdown" class="dropdown-menu" style="display: none; position: absolute; right: 0; top: 120%; width: 300px; background: white; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 50;">
                <div style="padding: 1rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                    <strong style="color: var(--primary-color);">Notificaciones</strong>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <form action="{{ route('notifications.readAll') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" style="background: none; border: none; color: var(--accent-color); font-size: 0.8rem; cursor: pointer; padding: 0;">Marcar leídas</button>
                        </form>
                    @endif
                </div>
                <div style="max-height: 300px; overflow-y: auto;">
                    @forelse(Auth::user()->unreadNotifications as $notification)
                        <div style="padding: 1rem; border-bottom: 1px solid #f3f4f6; display: flex; gap: 1rem; align-items: flex-start; {{ $loop->last ? 'border-bottom: none;' : '' }}">
                            <div style="color: var(--accent-color); margin-top: 0.2rem;">
                                <i class="{{ $notification->data['icon'] ?? 'fas fa-info-circle' }}"></i>
                            </div>
                            <div style="flex: 1;">
                                <a href="{{ $notification->data['url'] ?? '#' }}" style="text-decoration: none; display: block;">
                                    <h5 style="margin: 0 0 0.25rem; font-size: 0.9rem; color: var(--text-main);">{{ $notification->data['title'] ?? 'Notificación' }}</h5>
                                    <p style="margin: 0 0 0.5rem; font-size: 0.8rem; color: var(--text-muted);">{{ $notification->data['message'] ?? '' }}</p>
                                </a>
                                <span style="font-size: 0.7rem; color: #9ca3af;">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: #9ca3af; cursor: pointer;" title="Marcar como leída">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div style="padding: 1.5rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">
                            No tienes nuevas notificaciones
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="user-profile" style="position: relative; cursor: pointer;" onclick="document.getElementById('user-dropdown').classList.toggle('show')">
            <div class="user-info">
                <span class="user-name">{{ Auth::user()->name }}</span>
                <span class="user-role">{{ Auth::user()->roles->first()->nombre ?? 'Usuario' }}</span>
            </div>
            <div class="user-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            
            <div id="user-dropdown" class="dropdown-menu" style="display: none; position: absolute; right: 0; top: 120%; width: 200px; background: white; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 50; overflow: hidden;">
                <a href="{{ route('profile.index') }}" style="display: block; padding: 0.75rem 1rem; color: var(--text-main); text-decoration: none; border-bottom: 1px solid var(--border-color); font-size: 0.9rem;">
                    <i class="fas fa-user" style="margin-right: 0.5rem; color: var(--text-muted);"></i> Mi Perfil
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="width: 100%; text-align: left; padding: 0.75rem 1rem; background: none; border: none; color: #ef4444; font-size: 0.9rem; cursor: pointer;">
                        <i class="fas fa-sign-out-alt" style="margin-right: 0.5rem;"></i> Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<style>
    .dropdown-menu.show {
        display: block !important;
    }
</style>
