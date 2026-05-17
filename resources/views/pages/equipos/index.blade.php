@extends('layouts.dashboard')

@section('title', 'Inventario de Equipos - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Inventario General</h1>
            <p>Listado completo de equipos y activos del laboratorio.</p>
        </div>
        @can('equipos.create')
        <a href="{{ route('equipos.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Nuevo Equipo
        </a>
        @endcan
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem; padding: 1.25rem;">
        <form action="{{ route('equipos.index') }}" method="GET" class="form-grid" style="margin-bottom: 0; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label style="font-size: 0.8rem;">Buscar</label>
                <input type="text" name="search" class="form-control" placeholder="Nombre, código..." value="{{ request('search') }}" style="padding: 0.5rem 0.75rem;">
            </div>
            <div class="form-group">
                <label style="font-size: 0.8rem;">Categoría</label>
                <select name="categoria" class="form-control" style="padding: 0.5rem 0.75rem;">
                    <option value="">Todas</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label style="font-size: 0.8rem;">Estado</label>
                <select name="estado" class="form-control" style="padding: 0.5rem 0.75rem;">
                    <option value="">Todos</option>
                    @foreach($estados as $est)
                        <option value="{{ $est->id }}" {{ request('estado') == $est->id ? 'selected' : '' }}>{{ $est->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="display: flex; align-items: flex-end; gap: 0.5rem;">
                <button type="submit" class="btn-primary" style="flex: 1; padding: 0.5rem;"><i class="fas fa-filter"></i></button>
                @if(request()->anyFilled(['search', 'categoria', 'estado']))
                    <a href="{{ route('equipos.index') }}" class="btn-secondary" style="padding: 0.5rem;"><i class="fas fa-times"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="card table-card" style="padding: 0;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 1.5rem;">ID</th>
                        <th>Imagen</th>
                        <th>Nombre / Código</th>
                        <th>Categoría</th>
                        <th>Marca / Modelo</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th style="padding-right: 1.5rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipos as $equipo)
                    <tr>
                        <td style="padding-left: 1.5rem; color: var(--text-muted);">#{{ $equipo->id }}</td>
                        <td>
                            @if($equipo->imagen)
                                <img src="{{ asset('storage/' . $equipo->imagen) }}" alt="" class="table-img" style="border: 1px solid var(--border-color);">
                            @else
                                <div class="table-img-placeholder"><i class="fas fa-laptop"></i></div>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column;">
                                <a href="{{ route('equipos.show', $equipo->id) }}" style="text-decoration: none; color: var(--primary-color); font-weight: 700;">
                                    {{ $equipo->nombre }}
                                </a>
                                <span style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace;">{{ $equipo->codigo_interno }}</span>
                            </div>
                        </td>
                        <td>{{ $equipo->categoria->nombre }}</td>
                        <td>{{ $equipo->marca->nombre }} / {{ $equipo->modelo->nombre }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.85rem;">
                                <i class="fas fa-map-marker-alt" style="color: var(--accent-color); font-size: 0.75rem;"></i>
                                {{ $equipo->ubicacion->nombre }}
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: {{ $equipo->estado->color }}15; color: {{ $equipo->estado->color }}; border: 1px solid {{ $equipo->estado->color }}30;">
                                {{ $equipo->estado->nombre }}
                            </span>
                        </td>
                        <td style="padding-right: 1.5rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                @can('equipos.edit')
                                <a href="{{ route('equipos.edit', $equipo->id) }}" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" title="Editar"><i class="fas fa-edit"></i></a>
                                @endcan
                                
                                @can('equipos.delete')
                                <form action="{{ route('equipos.destroy', $equipo->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary btn-delete" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; color: #ef4444; border: none; cursor: pointer;" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 5rem;">
                            <i class="fas fa-search" style="font-size: 3rem; color: #d1d5db; display: block; margin-bottom: 1rem;"></i>
                            <p style="color: var(--text-muted);">No se encontraron equipos que coincidan con los criterios.</p>
                            <a href="{{ route('equipos.index') }}" style="color: var(--accent-color); font-size: 0.9rem; margin-top: 0.5rem; display: inline-block;">Ver todo el inventario</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($equipos->hasPages())
        <div style="padding: 1.5rem; border-top: 1px solid var(--border-color);">
            {{ $equipos->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Confirmación de eliminación
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción enviará el equipo a la papelera. Podrás recuperarlo más tarde si es necesario.",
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
