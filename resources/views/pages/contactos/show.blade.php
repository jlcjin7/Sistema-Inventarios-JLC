@extends('layouts.dashboard')

@section('title', 'Ver Mensaje - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Detalle del Mensaje</h1>
            <p>Mensaje enviado por {{ $contacto->name }}.</p>
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <a href="{{ route('contactos.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Mensajes
            </a>
            <form action="{{ route('contactos.destroy', $contacto->id) }}" method="POST" class="delete-form" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-secondary" style="color: #ef4444; border-color: #fca5a5; cursor: pointer; padding: 0.5rem 1rem;">
                    <i class="fas fa-trash"></i> Eliminar Mensaje
                </button>
            </form>
        </div>
    </div>

    <div class="card" style="max-width: 800px;">
        <div style="margin-bottom: 1.5rem;">
            <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;"><i class="fas fa-user" style="margin-right: 0.5rem;"></i> {{ $contacto->name }}</h3>
            <p style="color: var(--text-muted);"><i class="fas fa-envelope" style="margin-right: 0.5rem;"></i> {{ $contacto->email }}</p>
            <p style="color: var(--text-muted);"><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i> {{ $contacto->created_at->format('d/m/Y H:i:s') }}</p>
        </div>

        <div style="background: var(--bg-light); padding: 1.5rem; border-radius: 8px; border: 1px solid var(--border-color);">
            <h4 style="margin-top: 0; color: var(--text-main); margin-bottom: 1rem;">Mensaje:</h4>
            <p style="line-height: 1.6; color: var(--text-main); white-space: pre-wrap;">{{ $contacto->message }}</p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción eliminará permanentemente el mensaje de contacto.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#064e3b',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#ffffff',
                    borderRadius: '12px'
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
