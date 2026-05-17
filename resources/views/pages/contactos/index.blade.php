@extends('layouts.dashboard')

@section('title', 'Mensajes de Contacto - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Mensajes de Contacto</h1>
            <p>Bandeja de entrada de los mensajes enviados desde la página principal.</p>
        </div>
    </div>

    <div class="card table-card" style="padding: 0;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 1.5rem;">Nombre</th>
                        <th>Email</th>
                        <th>Fecha</th>
                        <th style="padding-right: 1.5rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contactos as $contacto)
                    <tr style="{{ !$contacto->is_read ? 'background-color: #f8fafc;' : '' }}">
                        <td class="td-name" style="padding-left: 1.5rem;">
                            <div style="width: 36px; height: 36px; background: {{ !$contacto->is_read ? 'var(--primary-color)' : 'var(--bg-light)' }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; color: {{ !$contacto->is_read ? 'white' : 'var(--primary-color)' }}; border: 1px solid var(--border-color); flex-shrink: 0;">
                                <i class="{{ !$contacto->is_read ? 'fas fa-envelope' : 'fas fa-envelope-open-text' }}"></i>
                            </div>
                            <strong style="color: var(--primary-color);">{{ $contacto->name }}</strong>
                        </td>
                        <td style="{{ !$contacto->is_read ? 'font-weight: 600; color: var(--text-main);' : '' }}">{{ $contacto->email }}</td>
                        <td style="{{ !$contacto->is_read ? 'font-weight: 600; color: var(--text-main);' : '' }}">{{ $contacto->created_at->format('d/m/Y H:i') }}</td>
                        <td style="padding-right: 1.5rem;">
                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                <a href="{{ route('contactos.show', $contacto->id) }}" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" title="Ver Mensaje"><i class="fas fa-eye"></i></a>
                                <form action="{{ route('contactos.destroy', $contacto->id) }}" method="POST" class="delete-form" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary btn-delete" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; color: #ef4444; border: none; cursor: pointer;" title="Eliminar Mensaje">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @if(!$contacto->is_read)
                                    <span class="badge" style="background: #10b981; color: white; font-size: 0.7rem; padding: 0.2rem 0.5rem; border-radius: 4px;">Nuevo</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem;">No hay mensajes de contacto.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($contactos->hasPages())
        <div style="padding: 1.5rem; border-top: 1px solid var(--border-color);">
            {{ $contactos->links() }}
        </div>
        @endif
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
