@extends('layouts.dashboard')

@section('title', 'Cambiar Contraseña - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Seguridad de la Cuenta</h1>
            <p>Actualice su contraseña periódicamente para mantener su cuenta protegida.</p>
        </div>
    </div>

    <div style="max-width: 600px; margin: 0 auto;">
        <div class="card">
            <div class="section-header">
                <i class="fas fa-lock"></i>
                <h3>Cambiar Contraseña</h3>
            </div>

            @if(session('success'))
                <div style="background: #10b98115; color: #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>Contraseña Actual</label>
                    <div style="position: relative;">
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="••••••••" required>
                        <i class="fas fa-key" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    </div>
                    @error('current_password')
                        <span style="color: #ef4444; font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 caracteres" required>
                        @error('password')
                            <span style="color: #ef4444; font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Confirmar Nueva Contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repita la contraseña" required>
                    </div>
                </div>

                <div style="background: var(--bg-light); padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid var(--accent-color);">
                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem; color: var(--accent-color);"></i>
                        Una vez cambiada la contraseña, deberá usar la nueva clave en su próximo inicio de sesión.
                    </p>
                </div>

                <div class="form-actions" style="border: none; padding: 0;">
                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">
                        <i class="fas fa-shield-alt"></i> Actualizar Seguridad
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .is-invalid {
        border-color: #ef4444 !important;
    }
</style>
@endpush
