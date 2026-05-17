@extends('layouts.dashboard')

@section('title', 'Editar Rol - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Editar Rol: {{ $role->nombre }}</h1>
            <p>Modifique el nombre, descripción o ajuste los permisos asignados a este rol.</p>
        </div>
        <a href="{{ route('roles.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        @if ($errors->any())
            <div class="alert alert-danger" style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fecaca;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-grid" style="grid-template-columns: 1fr; gap: 2rem;">
            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-id-card"></i>
                    <h3>Información del Rol</h3>
                </div>
                <div class="form-grid" style="grid-template-columns: 1fr 2fr; gap: 2rem; margin-bottom: 0;">
                    <div class="form-group">
                        <label for="nombre">Nombre del Rol</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej. Supervisor de Lab" value="{{ old('nombre', $role->nombre) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="descripcion">Descripción / Propósito</label>
                        <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Explique brevemente para qué sirve este rol..." value="{{ old('descripcion', $role->descripcion) }}">
                    </div>
                </div>
            </div>

            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-key"></i>
                    <h3>Configuración de Permisos</h3>
                </div>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 2rem;">
                    Active o desactive los permisos para este rol. Los cambios afectarán a todos los usuarios con este rol asignado.
                </p>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                    @php
                        $groupNames = [
                            'users' => 'Usuarios',
                            'equipos' => 'Equipos',
                            'mant' => 'Mantenimientos General',
                            'mantenimientos' => 'Mantenimientos',
                            'reports' => 'Reportes',
                        ];
                        $actionNames = [
                            'manage' => 'Gestionar Todo',
                            'view' => 'Ver / Consultar',
                            'create' => 'Crear Nuevo',
                            'edit' => 'Editar / Modificar',
                            'delete' => 'Eliminar',
                        ];
                    @endphp
                    @foreach($permissions as $group => $groupPerms)
                    <div class="permission-group-card" style="background: #f9fafb; border-radius: 16px; padding: 1.5rem; border: 1px solid var(--border-color); transition: all 0.2s;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 2px solid #fff;">
                            <div style="width: 32px; height: 32px; background: var(--primary-color); color: #fff; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                                <i class="fas fa-{{ $group == 'equipos' ? 'laptop' : ($group == 'mantenimientos' || $group == 'mant' ? 'tools' : ($group == 'users' ? 'users' : 'chart-bar')) }}"></i>
                            </div>
                            <h4 style="margin: 0; color: var(--primary-color); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 800;">
                                {{ strtoupper($groupNames[$group] ?? $group) }}
                            </h4>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            @foreach($groupPerms as $perm)
                            @php
                                $rawAction = explode('.', $perm->nombre)[1] ?? $perm->nombre;
                                $actionLabel = $actionNames[$rawAction] ?? ucfirst($rawAction);
                            @endphp
                            <label class="perm-label" style="display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer;">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" 
                                    {{ $role->permissions->contains($perm->id) || (is_array(old('permissions')) && in_array($perm->id, old('permissions'))) ? 'checked' : '' }}
                                    style="width: 1.2rem; height: 1.2rem; accent-color: var(--primary-color); margin-top: 0.15rem;">
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-size: 0.9rem; font-weight: 700; color: var(--text-main);">{{ $actionLabel }}</span>
                                    <span style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.3; margin-top: 0.1rem;">{{ $perm->descripcion }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 2rem;">
            <a href="{{ route('roles.index') }}" class="btn-secondary">Cancelar Cambios</a>
            <button type="submit" class="btn-primary">Actualizar Rol y Permisos</button>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .permission-group-card:hover {
        background: #fff !important;
        border-color: var(--primary-color)30 !important;
        box-shadow: 0 8px 16px rgba(0,0,0,0.04);
    }
    .perm-label:hover span:first-child {
        color: var(--accent-color) !important;
    }
</style>
@endpush
