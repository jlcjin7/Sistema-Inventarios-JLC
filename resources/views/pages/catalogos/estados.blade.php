@extends('layouts.dashboard')

@section('title', 'Estados - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Estados de Equipos</h1>
            <p>Defina las condiciones operativas de los activos.</p>
        </div>
        <button class="btn-primary" onclick="showModal('modalCreate')">
            <i class="fas fa-plus"></i> Nuevo Estado
        </button>
    </div>

    <div class="card table-card" style="padding: 0;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 1.5rem;">Estado</th>
                        <th>Color Identificador</th>
                        <th>Descripción</th>
                        <th>Equipos</th>
                        <th style="padding-right: 1.5rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($estados as $es)
                    <tr>
                        <td style="padding-left: 1.5rem;">
                            <span class="badge" style="background: {{ $es->color }}15; color: {{ $es->color }}; border: 1px solid {{ $es->color }}30; font-weight: 700;">
                                <i class="fas fa-circle" style="font-size: 0.6rem; margin-right: 0.4rem;"></i> {{ $es->nombre }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="width: 20px; height: 20px; background: {{ $es->color }}; border-radius: 4px;"></div>
                                <span style="font-family: monospace; font-size: 0.85rem;">{{ $es->color }}</span>
                            </div>
                        </td>
                        <td style="max-width: 250px; font-size: 0.85rem; color: var(--text-muted);">{{ $es->descripcion ?? 'N/A' }}</td>
                        <td><span class="badge" style="background: var(--bg-light); color: var(--text-main); font-weight: 700;">{{ $es->equipos_count }}</span></td>
                        <td style="padding-right: 1.5rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <button class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" onclick='editEstado(@json($es))'><i class="fas fa-edit"></i></button>
                                <form action="{{ route('estados.destroy', $es->id) }}" method="POST" class="delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; color: #ef4444;"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 4rem; color: var(--text-muted);">No hay estados registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Crear -->
    <div id="modalCreate" class="modal-overlay" style="display: none;">
        <div class="modal-content card" style="max-width: 450px; width: 90%;">
            <div class="section-header">
                <i class="fas fa-toggle-on"></i>
                <h3>Nuevo Estado</h3>
            </div>
            <form action="{{ route('estados.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Nombre del Estado</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej. Operativo, Dañado..." required>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Color (HEX)</label>
                    <input type="color" name="color" class="form-control" style="height: 45px; padding: 4px;" value="#10b981" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-actions" style="margin-top: 0; padding-top: 0; border: none;">
                    <button type="button" class="btn-secondary" onclick="hideModal('modalCreate')">Cancelar</button>
                    <button type="submit" class="btn-primary">Guardar Estado</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar -->
    <div id="modalEdit" class="modal-overlay" style="display: none;">
        <div class="modal-content card" style="max-width: 450px; width: 90%;">
            <div class="section-header">
                <i class="fas fa-edit"></i>
                <h3>Editar Estado</h3>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Nombre del Estado</label>
                    <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Color (HEX)</label>
                    <input type="color" name="color" id="edit_color" class="form-control" style="height: 45px; padding: 4px;" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>Descripción</label>
                    <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-actions" style="margin-top: 0; padding-top: 0; border: none;">
                    <button type="button" class="btn-secondary" onclick="hideModal('modalEdit')">Cancelar</button>
                    <button type="submit" class="btn-primary">Actualizar Cambios</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex; align-items: center; justify-content: center;
        z-index: 1000;
        backdrop-filter: blur(4px);
    }
    .modal-content {
        animation: modalFadeIn 0.3s ease-out;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@push('scripts')
<script>
    function showModal(id) {
        document.getElementById(id).style.display = 'flex';
    }
    function hideModal(id) {
        document.getElementById(id).style.display = 'none';
    }
    function editEstado(es) {
        document.getElementById('editForm').action = `/estados/${es.id}`;
        document.getElementById('edit_nombre').value = es.nombre;
        document.getElementById('edit_color').value = es.color;
        document.getElementById('edit_descripcion').value = es.descripcion || '';
        showModal('modalEdit');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar estado?',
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
