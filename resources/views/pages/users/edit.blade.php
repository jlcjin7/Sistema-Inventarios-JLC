@extends('layouts.dashboard')

@section('title', 'Editar Usuario - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Editar Usuario: {{ $user->name }}</h1>
            <p>Actualice la información de la cuenta y los permisos de acceso.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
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

        <div class="form-grid" style="gap: 2rem;">
            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-user-circle"></i>
                    <h3>Información de Cuenta</h3>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="name">Nombre Completo</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                    <div class="form-group">
                        <label for="celular">Celular</label>
                        <input type="text" id="celular" name="celular" class="form-control" value="{{ old('celular', $user->celular) }}">
                    </div>
                    <div class="form-group">
                        <label for="password">Nueva Contraseña (Opcional)</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Dejar en blanco para no cambiar">
                    </div>
                </div>

                <div class="form-group">
                    <label for="domicilio">Domicilio</label>
                    <textarea id="domicilio" name="domicilio" class="form-control" rows="2">{{ old('domicilio', $user->domicilio) }}</textarea>
                </div>
            </div>

            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-user-shield"></i>
                    <h3>Roles y Acceso</h3>
                </div>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                    Seleccione los roles asignados a este usuario.
                </p>
                <div class="roles-selection" style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($roles as $role)
                    @php
                        $userRoleIds = $user->roles->pluck('id')->toArray();
                    @endphp
                    <label class="role-checkbox-card" style="display: flex; align-items: flex-start; gap: 1rem; padding: 1.25rem; background: var(--bg-light); border-radius: 12px; cursor: pointer; transition: all 0.2s; border: 1px solid var(--border-color);">
                        <input type="checkbox" name="roles[]" value="{{ $role->id }}" 
                            {{ (is_array(old('roles')) && in_array($role->id, old('roles'))) || in_array($role->id, $userRoleIds) ? 'checked' : '' }} 
                            style="margin-top: 0.2rem; width: 1.2rem; height: 1.2rem; accent-color: var(--primary-color);">
                        <div style="display: flex; flex-direction: column;">
                            <strong style="color: var(--primary-color); font-size: 1rem;">{{ $role->nombre }}</strong>
                            <span style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.25rem;">{{ $role->descripcion ?? 'Sin descripción disponible.' }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn-secondary" onclick="window.location.reload();">Deshacer Cambios</button>
            <button type="submit" class="btn-primary">Actualizar Usuario</button>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .role-checkbox-card:hover {
        background: #fff !important;
        border-color: var(--primary-color) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transform: translateY(-2px);
    }
    .role-checkbox-card input:checked + div strong {
        color: var(--accent-color);
    }
</style>
@endpush
