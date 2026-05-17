@extends('layouts.dashboard')

@section('title', 'Historial de Mantenimientos - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Historial Global</h1>
            <p>Registro histórico de todos los servicios técnicos realizados o cancelados.</p>
        </div>
    </div>

    <div class="card table-card" style="padding: 0;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 1.5rem;">Fecha</th>
                        <th>Equipo</th>
                        <th>Tipo</th>
                        <th>Técnico</th>
                        <th>Costo</th>
                        <th>Estado</th>
                        <th style="padding-right: 1.5rem;">Detalles</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mantenimientos as $mant)
                    <tr>
                        <td style="padding-left: 1.5rem;">
                            <div style="display: flex; flex-direction: column;">
                                <strong style="font-size: 0.9rem;">{{ $mant->fecha_realizada ? $mant->fecha_realizada->format('d/m/Y') : $mant->fecha_programada->format('d/m/Y') }}</strong>
                                <span style="font-size: 0.7rem; color: var(--text-muted);">{{ $mant->fecha_realizada ? 'Realizado' : 'Programado' }}</span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column;">
                                <a href="{{ route('equipos.show', $mant->equipo_id) }}" style="text-decoration: none; color: var(--primary-color); font-weight: 700;">
                                    {{ $mant->equipo->nombre }}
                                </a>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $mant->equipo->codigo_interno }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: var(--bg-light); color: var(--text-main);">{{ $mant->tipo_mantenimiento }}</span>
                        </td>
                        <td>{{ $mant->tecnico->name }}</td>
                        <td>
                            @if($mant->costo)
                                <strong style="color: var(--accent-color);">${{ number_format($mant->costo, 2) }}</strong>
                            @else
                                <span style="color: var(--text-muted);">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="background: {{ $mant->estado == 'Completado' ? '#10b98115' : '#ef444415' }}; color: {{ $mant->estado == 'Completado' ? '#10b981' : '#ef4444' }};">
                                {{ $mant->estado }}
                            </span>
                        </td>
                        <td style="padding-right: 1.5rem;">
                            <button class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" 
                                data-problema="{{ $mant->descripcion_problema ?? 'Sin descripción' }}"
                                data-solucion="{{ $mant->solucion ?? 'No especificada' }}"
                                data-observaciones="{{ $mant->observaciones ?? 'Sin observaciones adicionales' }}"
                                onclick="showDetails(this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 4rem; color: var(--text-muted);">No hay registros en el historial.</td>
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

    <!-- Modal Detalle -->
    <div id="modalDetail" class="modal-overlay" style="display: none;">
        <div class="modal-content card" style="max-width: 600px; width: 95%;">
            <div class="section-header">
                <i class="fas fa-file-invoice"></i>
                <h3>Detalle del Servicio</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
                <div>
                    <label style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Problema Reportado</label>
                    <p id="det_problema" style="font-size: 0.9rem; margin-top: 0.25rem; line-height: 1.4;"></p>
                </div>
                <div>
                    <label style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Solución Aplicada</label>
                    <p id="det_solucion" style="font-size: 0.9rem; margin-top: 0.25rem; line-height: 1.4; color: var(--primary-color); font-weight: 600;"></p>
                </div>
            </div>
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                <label style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Observaciones Adicionales</label>
                <p id="det_observaciones" style="font-size: 0.85rem; margin-top: 0.25rem; font-style: italic;"></p>
            </div>
            <div class="form-actions" style="margin-top: 2rem; border: none; padding: 0;">
                <button type="button" class="btn-primary" onclick="hideModal('modalDetail')" style="width: 100%;">Cerrar</button>
            </div>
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
</style>
@endpush

@push('scripts')
<script>
    function showModal(id) { document.getElementById(id).style.display = 'flex'; }
    function hideModal(id) { document.getElementById(id).style.display = 'none'; }
    
    function showDetails(btn) {
        document.getElementById('det_problema').innerText = btn.getAttribute('data-problema');
        document.getElementById('det_solucion').innerText = btn.getAttribute('data-solucion');
        document.getElementById('det_observaciones').innerText = btn.getAttribute('data-observaciones');
        showModal('modalDetail');
    }
</script>
@endpush
