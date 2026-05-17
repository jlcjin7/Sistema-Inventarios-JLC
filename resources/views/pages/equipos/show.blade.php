@extends('layouts.dashboard')

@section('title', 'Detalles del Equipo - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Ficha del Equipo: {{ $equipo->nombre }}</h1>
            <p>Información detallada e historial de mantenimientos.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('equipos.edit', $equipo->id) }}" class="btn-secondary">
                <i class="fas fa-edit"></i> Editar Equipo
            </a>
            <a href="{{ route('equipos.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Listado
            </a>
        </div>
    </div>

    <div class="dashboard-grid" style="grid-template-columns: 1fr 2fr; gap: 2rem;">
        <!-- Lado Izquierdo: Ficha Técnica -->
        <div class="card" style="padding: 0; overflow: hidden; height: fit-content;">
            <div class="equipment-image-full">
                @if($equipo->imagen)
                    <img src="{{ asset('storage/' . $equipo->imagen) }}" alt="{{ $equipo->nombre }}" style="width: 100%; height: 280px; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 280px; background: var(--bg-light); display: flex; align-items: center; justify-content: center; color: #d1d5db;">
                        <i class="fas fa-laptop" style="font-size: 6rem;"></i>
                    </div>
                @endif
            </div>
            <div style="padding: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0; color: var(--primary-color);">Ficha Técnica</h3>
                    <span class="badge" style="background: {{ $equipo->estado->color }}15; color: {{ $equipo->estado->color }}; border: 1px solid {{ $equipo->estado->color }}30;">
                        {{ $equipo->estado->nombre }}
                    </span>
                </div>
                
                <div class="detail-list">
                    <div class="detail-item"><strong>Código Interno</strong> <span>{{ $equipo->codigo_interno }}</span></div>
                    <div class="detail-item"><strong>Número de Serial</strong> <span>{{ $equipo->serial }}</span></div>
                    <div class="detail-item"><strong>Categoría</strong> <span>{{ $equipo->categoria->nombre }}</span></div>
                    <div class="detail-item"><strong>Marca</strong> <span>{{ $equipo->marca->nombre }}</span></div>
                    <div class="detail-item"><strong>Modelo</strong> <span>{{ $equipo->modelo->nombre }}</span></div>
                    <div class="detail-item"><strong>Ubicación</strong> <span>{{ $equipo->ubicacion->nombre }}</span></div>
                    <div class="detail-item"><strong>Laboratorio</strong> <span>{{ $equipo->ubicacion->laboratorio }}</span></div>
                </div>

                <h3 style="margin-top: 2.5rem; margin-bottom: 1.5rem; color: var(--primary-color); border-top: 1px solid var(--border-color); padding-top: 1.5rem;">Información de Compra</h3>
                <div class="detail-list">
                    <div class="detail-item"><strong>Fecha Compra</strong> <span>{{ $equipo->fecha_compra ?? 'N/A' }}</span></div>
                    <div class="detail-item"><strong>Garantía Hasta</strong> <span>{{ $equipo->fecha_garantia ?? 'N/A' }}</span></div>
                    <div class="detail-item"><strong>Costo</strong> <span>${{ number_format($equipo->costo, 2) }}</span></div>
                    <div class="detail-item"><strong>Proveedor</strong> <span>{{ $equipo->proveedor ?? 'No especificado' }}</span></div>
                </div>
            </div>
        </div>

        <!-- Lado Derecho: Historial de Mantenimientos -->
        <div class="card" style="display: flex; flex-direction: column;">
            <div class="card-header" style="margin-bottom: 1.5rem;">
                <h3>Historial de Mantenimientos</h3>
                <a href="{{ route('mantenimientos.create', ['equipo_id' => $equipo->id]) }}" class="btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.85rem;">
                    <i class="fas fa-plus"></i> Programar Nuevo
                </a>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Técnico</th>
                            <th>Estado</th>
                            <th>Costo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($equipo->mantenimientos as $mant)
                        <tr>
                            <td>
                                <div style="display: flex; flex-direction: column;">
                                    <strong>{{ $mant->fecha_programada->format('d/m/Y') }}</strong>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $mant->fecha_programada->format('H:i') }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                                    {{ $mant->tipo_mantenimiento }}
                                </span>
                            </td>
                            <td>{{ $mant->tecnico->name }}</td>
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
                            <td><strong style="color: var(--text-main);">${{ number_format($mant->costo, 2) }}</strong></td>
                            <td>
                                <a href="{{ route('mantenimientos.edit', $mant->id) }}" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" title="Ver/Editar"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 5rem;">
                                <i class="fas fa-history" style="font-size: 3rem; color: #d1d5db; display: block; margin-bottom: 1rem;"></i>
                                <p style="color: var(--text-muted);">No hay registros de mantenimiento para este equipo.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($equipo->observaciones)
            <div style="margin-top: 2rem; padding: 1.5rem; background: var(--bg-light); border-radius: 12px; border-left: 4px solid var(--accent-color);">
                <h4 style="margin-top: 0; margin-bottom: 0.5rem; color: var(--primary-color);">Observaciones Generales</h4>
                <p style="margin: 0; font-size: 0.95rem; color: var(--text-main); line-height: 1.5;">{{ $equipo->observaciones }}</p>
            </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .detail-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.95rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }
    .detail-item strong {
        color: var(--text-muted);
        font-weight: 500;
    }
    .detail-item span {
        font-weight: 600;
        color: var(--text-main);
    }
</style>
@endpush
