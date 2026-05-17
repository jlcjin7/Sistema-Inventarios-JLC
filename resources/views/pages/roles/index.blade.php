@extends('layouts.dashboard')

@section('title', 'Gestión de Roles - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Roles y Permisos</h1>
            <p>Defina los niveles de acceso y responsabilidades del personal.</p>
        </div>
        <a href="{{ route('roles.create') }}" class="btn-primary">
            <i class="fas fa-shield-alt"></i> Nuevo Rol
        </a>
    </div>

    <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
        @foreach($roles as $role)
        <div class="card role-card" style="padding: 1.5rem; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s, box-shadow 0.2s; border: 1px solid var(--border-color);">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.25rem;">
                    <div style="width: 48px; height: 48px; background: var(--primary-color)10; color: var(--primary-color); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <span class="badge" style="background: var(--bg-light); color: var(--text-muted); border: 1px solid var(--border-color);">
                        {{ $role->users_count }} Usuarios
                    </span>
                </div>
                <h3 style="margin: 0; color: var(--primary-color); font-size: 1.3rem; font-weight: 700;">{{ $role->nombre }}</h3>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin: 0.75rem 0 1.5rem; line-height: 1.5;">{{ $role->descripcion ?? 'Sin descripción proporcionada.' }}</p>
                
                <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; margin-bottom: 1.5rem;">
                    <span style="font-size: 0.75rem; color: var(--text-muted); width: 100%; margin-bottom: 0.25rem;">Permisos activos:</span>
                    @foreach($role->permissions->take(4) as $perm)
                        <span style="font-size: 0.7rem; background: var(--accent-color)10; color: var(--accent-color); padding: 0.15rem 0.4rem; border-radius: 4px; border: 1px solid var(--accent-color)20;">
                            {{ explode('.', $perm->nombre)[1] ?? $perm->nombre }}
                        </span>
                    @endforeach
                    @if($role->permissions->count() > 4)
                        <span style="font-size: 0.7rem; color: var(--text-muted); padding: 0.15rem 0.4rem;">+{{ $role->permissions->count() - 4 }} más</span>
                    @endif
                </div>
            </div>
            
            <div style="display: flex; gap: 0.5rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                <a href="{{ route('roles.edit', $role->id) }}" class="btn-secondary" style="flex: 1; text-align: center; font-size: 0.85rem; padding: 0.6rem;">
                    <i class="fas fa-cog"></i> Configurar
                </a>
                @if($role->users_count == 0)
                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="delete-form" style="flex: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-secondary" style="color: #ef4444; padding: 0.6rem 0.8rem; border-color: #fee2e2;">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@endsection

@push('styles')
<style>
    .role-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        border-color: var(--primary-color)40;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar este rol?',
                    text: "Esta acción no se puede deshacer.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#064e3b',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
