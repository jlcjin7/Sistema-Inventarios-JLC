@extends('layouts.dashboard')

@section('title', 'Ubicaciones - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Ubicaciones y Laboratorios</h1>
            <p>Gestione los espacios físicos donde se encuentran los equipos.</p>
        </div>
        <button class="btn-primary" onclick="showModal('modalCreate')">
            <i class="fas fa-plus"></i> Nueva Ubicación
        </button>
    </div>

    <div class="card table-card" style="padding: 0;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 1.5rem;">Ubicación</th>
                        <th>Laboratorio / Área</th>
                        <th>Equipos</th>
                        <th>Estado</th>
                        <th style="padding-right: 1.5rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ubicaciones as $ub)
                    <tr>
                        <td style="padding-left: 1.5rem;"><strong style="color: var(--primary-color);">{{ $ub->nombre }}</strong></td>
                        <td>{{ $ub->laboratorio }}</td>
                        <td><span class="badge" style="background: var(--bg-light); color: var(--text-main); font-weight: 700;">{{ $ub->equipos_count }}</span></td>
                        <td>
                            <span class="badge" style="background: {{ $ub->estado ? '#10b98115' : '#ef444415' }}; color: {{ $ub->estado ? '#10b981' : '#ef4444' }};">
                                {{ $ub->estado ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td style="padding-right: 1.5rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <button class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" onclick='editUbicacion(@json($ub))'><i class="fas fa-edit"></i></button>
                                <form action="{{ route('ubicaciones.destroy', $ub->id) }}" method="POST" class="delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; color: #ef4444;"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 4rem; color: var(--text-muted);">No hay ubicaciones registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Crear -->
    <div id="modalCreate" class="modal-overlay" style="display: none;">
        <div class="modal-content card" style="max-width: 500px; width: 90%;">
            <div class="section-header">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Nueva Ubicación</h3>
            </div>
            <form action="{{ route('ubicaciones.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Nombre del Espacio (Ej. Estante A, Mesón 1)</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre específico" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Laboratorio / Facultad</label>
                    <input type="text" name="laboratorio" class="form-control" placeholder="Ej. Laboratorio de Química 2" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>Descripción (Opcional)</label>
                    <textarea name="descripcion" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-actions" style="margin-top: 0; padding-top: 0; border: none;">
                    <button type="button" class="btn-secondary" onclick="hideModal('modalCreate')">Cancelar</button>
                    <button type="submit" class="btn-primary">Guardar Ubicación</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar -->
    <div id="modalEdit" class="modal-overlay" style="display: none;">
        <div class="modal-content card" style="max-width: 500px; width: 90%;">
            <div class="section-header">
                <i class="fas fa-edit"></i>
                <h3>Editar Ubicación</h3>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Nombre del Espacio</label>
                    <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Laboratorio / Facultad</label>
                    <input type="text" name="laboratorio" id="edit_laboratorio" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Descripción</label>
                    <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>Estado</label>
                    <select name="estado" id="edit_estado" class="form-control">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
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
    function editUbicacion(ub) {
        document.getElementById('editForm').action = `/ubicaciones/${ub.id}`;
        document.getElementById('edit_nombre').value = ub.nombre;
        document.getElementById('edit_laboratorio').value = ub.laboratorio;
        document.getElementById('edit_descripcion').value = ub.descripcion || '';
        document.getElementById('edit_estado').value = ub.estado;
        showModal('modalEdit');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar ubicación?',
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
