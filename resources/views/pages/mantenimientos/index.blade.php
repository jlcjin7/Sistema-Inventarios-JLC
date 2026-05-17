@extends('layouts.dashboard')

@section('title', 'Gestión de Mantenimientos - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Mantenimientos</h1>
            <p>Programación y seguimiento de servicios técnicos.</p>
        </div>
        @can('mantenimientos.create')
        <a href="{{ route('mantenimientos.create') }}" class="btn-primary">
            <i class="fas fa-tools"></i> Programar Mantenimiento
        </a>
        @endcan
    </div>

    <div class="card table-card" style="padding: 0;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 1.5rem;">Equipo</th>
                        <th>Tipo</th>
                        <th>Técnico</th>
                        <th>Fecha Programada</th>
                        <th>Estado</th>
                        <th style="padding-right: 1.5rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mantenimientos as $mant)
                    <tr>
                        <td class="td-name" style="padding-left: 1.5rem;">
                            @if($mant->equipo->imagen)
                                <img src="{{ asset('storage/' . $mant->equipo->imagen) }}" alt="" class="table-img">
                            @else
                                <div class="table-img-placeholder"><i class="fas fa-laptop"></i></div>
                            @endif
                            <div style="display: flex; flex-direction: column;">
                                <strong style="color: var(--primary-color);">{{ $mant->equipo->nombre }}</strong>
                                <span style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace;">{{ $mant->equipo->codigo_interno }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                                {{ $mant->tipo_mantenimiento }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="width: 24px; height: 24px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">
                                    {{ substr($mant->tecnico->name, 0, 1) }}
                                </div>
                                {{ $mant->tecnico->name }}
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column;">
                                <span>{{ $mant->fecha_programada->format('d/m/Y') }}</span>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $mant->fecha_programada->format('H:i') }}</span>
                            </div>
                        </td>
                        <td>
                            @php
                                $statusColor = [
                                    'Pendiente' => '#f59e0b',
                                    'En Proceso' => '#3b82f6',
                                    'Completado' => '#10b981',
                                    'Cancelado' => '#ef4444'
                                ][$mant->estado] ?? '#6b7280';
                            @endphp
                            <span class="badge" style="background: {{ $statusColor }}15; color: {{ $statusColor }}; border: 1px solid {{ $statusColor }}30;">
                                {{ $mant->estado }}
                            </span>
                        </td>
                        <td style="padding-right: 1.5rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                @can('mantenimientos.edit')
                                <a href="{{ route('mantenimientos.edit', $mant->id) }}" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" title="Editar"><i class="fas fa-edit"></i></a>
                                @endcan

                                @can('mantenimientos.delete')
                                <form action="{{ route('mantenimientos.destroy', $mant->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; color: #ef4444; border: none; cursor: pointer;" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 5rem;">
                            <i class="fas fa-tools" style="font-size: 3rem; color: #d1d5db; display: block; margin-bottom: 1rem;"></i>
                            <p style="color: var(--text-muted);">No hay mantenimientos programados.</p>
                            <a href="{{ route('mantenimientos.create') }}" style="color: var(--accent-color); font-size: 0.9rem; margin-top: 0.5rem; display: inline-block;">Programar el primero</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($mantenimientos->hasPages())
        <div style="padding: 1.5rem; border-top: 1px solid var(--border-color);">
            {{ $mantenimientos->links() }}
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
                    title: '¿Eliminar mantenimiento?',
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
