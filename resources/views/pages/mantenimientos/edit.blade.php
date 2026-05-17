@extends('layouts.dashboard')

@section('title', 'Actualizar Mantenimiento - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Actualizar Mantenimiento</h1>
            <p>Registre los avances o finalice el servicio técnico para el equipo {{ $mantenimiento->equipo->nombre }}.</p>
        </div>
        <a href="{{ route('mantenimientos.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <form action="{{ route('mantenimientos.update', $mantenimiento->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        @if ($errors->any())
            <div class="alert alert-danger" style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fecaca;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-grid">
            <!-- Columna Izquierda: Información General -->
            <div class="form-card">
                <div class="section-header">
                    <i class="fas fa-info-circle"></i>
                    <h3>Detalles del Servicio</h3>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label>Equipo</label>
                    <input type="hidden" name="equipo_id" value="{{ $mantenimiento->equipo_id }}">
                    <input type="text" class="form-control" value="{{ $mantenimiento->equipo->nombre }} ({{ $mantenimiento->equipo->codigo_interno }})" disabled>
                </div>
                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="tipo_mantenimiento">Tipo</label>
                        <select id="tipo_mantenimiento" name="tipo_mantenimiento" class="form-control" required>
                            <option value="Preventivo" {{ $mantenimiento->tipo_mantenimiento == 'Preventivo' ? 'selected' : '' }}>Preventivo</option>
                            <option value="Correctivo" {{ $mantenimiento->tipo_mantenimiento == 'Correctivo' ? 'selected' : '' }}>Correctivo</option>
                            <option value="Predictivo" {{ $mantenimiento->tipo_mantenimiento == 'Predictivo' ? 'selected' : '' }}>Predictivo</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select id="estado" name="estado" class="form-control" required>
                            <option value="Pendiente" {{ $mantenimiento->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="En Proceso" {{ $mantenimiento->estado == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                            <option value="Completado" {{ $mantenimiento->estado == 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ $mantenimiento->estado == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="margin-top: 1rem;">
                    <label for="tecnico_id">Técnico Responsable</label>
                    <select id="tecnico_id" name="tecnico_id" class="form-control" required>
                        @foreach($tecnicos as $tecnico)
                            <option value="{{ $tecnico->id }}" {{ $mantenimiento->tecnico_id == $tecnico->id ? 'selected' : '' }}>
                                {{ $tecnico->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                    <div class="form-group">
                        <label for="fecha_programada">Fecha Programada</label>
                        <input type="datetime-local" id="fecha_programada" name="fecha_programada" class="form-control" value="{{ $mantenimiento->fecha_programada->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="fecha_realizada">Fecha Realizada</label>
                        <input type="datetime-local" id="fecha_realizada" name="fecha_realizada" class="form-control" value="{{ $mantenimiento->fecha_realizada ? $mantenimiento->fecha_realizada->format('Y-m-d\TH:i') : '' }}">
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Resolución y Costos -->
            <div class="form-card">
                <div class="section-header">
                    <i class="fas fa-check-double"></i>
                    <h3>Resolución y Costos</h3>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label for="costo">Costo del Servicio ($)</label>
                    <input type="number" step="0.01" id="costo" name="costo" class="form-control" placeholder="0.00" value="{{ old('costo', $mantenimiento->costo) }}">
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label for="descripcion_problema">Reporte Inicial</label>
                    <textarea id="descripcion_problema" name="descripcion_problema" class="form-control" rows="2">{{ old('descripcion_problema', $mantenimiento->descripcion_problema) }}</textarea>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label for="solucion">Solución Aplicada</label>
                    <textarea id="solucion" name="solucion" class="form-control" rows="3" placeholder="Describa el trabajo realizado...">{{ old('solucion', $mantenimiento->solucion) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="observaciones">Observaciones Adicionales</label>
                    <textarea id="observaciones" name="observaciones" class="form-control" rows="2">{{ old('observaciones', $mantenimiento->observaciones) }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('mantenimientos.index') }}" class="btn-secondary">Cancelar</a>
            <button type="submit" class="btn-primary">Guardar Cambios</button>
        </div>
    </form>
@endsection
