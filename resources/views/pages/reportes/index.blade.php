@extends('layouts.dashboard')

@section('title', 'Generación de Reportes - ' . ($global_config['site_name'] ?? 'LabInventory'))

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Centro de Reportes</h1>
            <p>Exporte la información estratégica del laboratorio en formato PDF profesional.</p>
        </div>
    </div>

    <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
        
        <!-- Card: Inventario -->
        <div class="card" style="padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid var(--border-color); transition: transform 0.2s;">
            <div>
                <div style="display: flex; gap: 1.5rem; align-items: center; margin-bottom: 1.5rem;">
                    <div style="width: 64px; height: 64px; background: #fee2e2; color: #ef4444; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 1.4rem; color: var(--primary-color);">Inventario General</h3>
                        <p style="margin: 0.25rem 0 0; color: var(--text-muted); font-size: 0.95rem;">Exportación completa de activos con detalles técnicos y ubicación.</p>
                    </div>
                </div>
                <div style="background: var(--bg-light); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <ul style="margin: 0; padding-left: 1.5rem; font-size: 0.85rem; color: var(--text-main); display: flex; flex-direction: column; gap: 0.5rem;">
                        <li>Incluye códigos internos y números de serie.</li>
                        <li>Organizado por categorías y marcas.</li>
                        <li>Estado operativo de cada equipo.</li>
                    </ul>
                </div>
            </div>
            <form action="{{ route('reportes.inventario.pdf') }}" method="GET">
                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label style="font-weight: 700; font-size: 0.8rem;">FILTRAR POR MARCA</label>
                        <select name="marca_id" class="form-control" style="background: var(--bg-light);">
                            <option value="">Todas las marcas</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label style="font-weight: 700; font-size: 0.8rem;">UBICACIÓN</label>
                        <select name="ubicacion_id" class="form-control" style="background: var(--bg-light);">
                            <option value="">Todas las ubicaciones</option>
                            @foreach($ubicaciones as $ubi)
                                <option value="{{ $ubi->id }}">{{ $ubi->nombre }} ({{ $ubi->laboratorio }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                    <button type="submit" name="format" value="pdf" class="btn-primary" style="flex: 1; justify-content: center; background: #ef4444; border-color: #ef4444; padding: 0.75rem;">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                    <button type="submit" formaction="{{ route('reportes.inventario.excel') }}" class="btn-primary" style="flex: 1; justify-content: center; background: #10b981; border-color: #10b981; padding: 0.75rem;">
                        <i class="fas fa-file-excel"></i> Excel
                    </button>
                </div>
            </form>
        </div>

        <!-- Card: Mantenimientos -->
        <div class="card" style="padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid var(--border-color); transition: transform 0.2s;">
            <div>
                <div style="display: flex; gap: 1.5rem; align-items: center; margin-bottom: 1.5rem;">
                    <div style="width: 64px; height: 64px; background: #e0e7ff; color: #4f46e5; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 1.4rem; color: var(--primary-color);">Gestión Técnica</h3>
                        <p style="margin: 0.25rem 0 0; color: var(--text-muted); font-size: 0.95rem;">Reporte detallado de servicios técnicos y costos mensuales.</p>
                    </div>
                </div>
                
                <form action="{{ route('reportes.mantenimientos.pdf') }}" method="GET">
                    <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <div class="form-group">
                            <label style="font-weight: 700; font-size: 0.8rem;">MES DE CONSULTA</label>
                            <select name="mes" class="form-control" style="background: var(--bg-light);">
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ date('m') == $m ? 'selected' : '' }}>
                                        {{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="font-weight: 700; font-size: 0.8rem;">AÑO</label>
                            <select name="anio" class="form-control" style="background: var(--bg-light);">
                                @foreach(range(date('Y')-2, date('Y')) as $a)
                                    <option value="{{ $a }}" {{ date('Y') == $a ? 'selected' : '' }}>{{ $a }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" formaction="{{ route('reportes.mantenimientos.pdf') }}" class="btn-primary" style="flex: 1; justify-content: center; background: #4f46e5; border-color: #4f46e5; padding: 0.75rem;">
                            <i class="fas fa-file-pdf"></i> PDF
                        </button>
                        <button type="submit" formaction="{{ route('reportes.mantenimientos.excel') }}" class="btn-primary" style="flex: 1; justify-content: center; background: #10b981; border-color: #10b981; padding: 0.75rem;">
                            <i class="fas fa-file-excel"></i> Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('styles')
<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
</style>
@endpush
