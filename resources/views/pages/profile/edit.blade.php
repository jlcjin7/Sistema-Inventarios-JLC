@extends('layouts.dashboard')

@section('title', 'Mi Perfil - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Mis Datos Personales</h1>
            <p>Mantenga su información de contacto actualizada para recibir notificaciones del sistema.</p>
        </div>
    </div>

    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card">
            <div class="section-header">
                <i class="fas fa-user-circle"></i>
                <h3>Información del Perfil</h3>
            </div>

            @if(session('success'))
                <div style="background: #10b98115; color: #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>Nombre Completo</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Nombre de Usuario</label>
                        <input type="text" class="form-control" value="{{ $user->username }}" disabled style="background: var(--bg-light); cursor: not-allowed;">
                        <small style="color: var(--text-muted);">El nombre de usuario no se puede cambiar.</small>
                    </div>
                </div>

                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Número de Celular</label>
                        <div style="position: relative;">
                            <input type="text" name="celular" class="form-control" value="{{ old('celular', $user->celular) }}" placeholder="Ej. +593 999 999 999">
                            <i class="fas fa-phone" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label>Domicilio / Dirección de Residencia</label>
                    <textarea name="domicilio" class="form-control" rows="3" placeholder="Dirección completa...">{{ old('domicilio', $user->domicilio) }}</textarea>
                </div>

                <div class="form-actions" style="border: none; padding: 0;">
                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">
                        <i class="fas fa-save"></i> Guardar Cambios en el Perfil
                    </button>
                </div>
            </form>
        </div>

        <div class="card" style="margin-top: 2rem; border-left: 4px solid #4f46e5;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h4 style="margin: 0; color: var(--primary-color);">Seguridad de la Cuenta</h4>
                    <p style="margin: 0.25rem 0 0; color: var(--text-muted); font-size: 0.85rem;">¿Desea actualizar su contraseña de acceso?</p>
                </div>
                <a href="{{ route('profile.password') }}" class="btn-secondary">
                    <i class="fas fa-lock"></i> Gestionar Contraseña
                </a>
            </div>
        </div>
    </div>
@endsection
