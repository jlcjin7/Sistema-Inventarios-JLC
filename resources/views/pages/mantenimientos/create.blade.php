@extends('layouts.dashboard')

@section('title', 'Programar Mantenimiento - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Programar Mantenimiento</h1>
            <p>Registre un nuevo servicio técnico para un equipo.</p>
        </div>
        <a href="{{ route('mantenimientos.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <form action="{{ route('mantenimientos.store') }}" method="POST">
        @csrf
        
        @if ($errors->any())
            <div class="alert alert-danger" style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fecaca;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <div class="section-header">
                <i class="fas fa-tools"></i>
                <h3>Detalles del Mantenimiento</h3>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="equipo_id">Equipo</label>
                    <select id="equipo_id" name="equipo_id" class="form-control" required>
                        <option value="">Seleccione un equipo</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}" {{ old('equipo_id', request('equipo_id')) == $equipo->id ? 'selected' : '' }}>
                                {{ $equipo->nombre }} ({{ $equipo->codigo_interno }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="tecnico_id">Técnico Responsable</label>
                    <select id="tecnico_id" name="tecnico_id" class="form-control" required>
                        <option value="">Seleccione un técnico</option>
                        @foreach($tecnicos as $tecnico)
                            <option value="{{ $tecnico->id }}" {{ old('tecnico_id') == $tecnico->id ? 'selected' : '' }}>
                                {{ $tecnico->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="tipo_mantenimiento">Tipo de Mantenimiento</label>
                    <select id="tipo_mantenimiento" name="tipo_mantenimiento" class="form-control" required>
                        <option value="Preventivo" {{ old('tipo_mantenimiento') == 'Preventivo' ? 'selected' : '' }}>Preventivo</option>
                        <option value="Correctivo" {{ old('tipo_mantenimiento') == 'Correctivo' ? 'selected' : '' }}>Correctivo</option>
                        <option value="Predictivo" {{ old('tipo_mantenimiento') == 'Predictivo' ? 'selected' : '' }}>Predictivo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="fecha_programada">Fecha Programada</label>
                    <input type="datetime-local" id="fecha_programada" name="fecha_programada" class="form-control" value="{{ old('fecha_programada') }}" required>
                </div>
                <div class="form-group">
                    <label for="estado">Estado Inicial</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="Pendiente" {{ old('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="En Proceso" {{ old('estado') == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                    </select>
                </div>
            </div>

            <div class="form-group full-width" style="margin-top: 1.5rem;">
                <label for="descripcion_problema">Descripción del Problema / Motivo</label>
                <textarea id="descripcion_problema" name="descripcion_problema" class="form-control" rows="3" placeholder="Detalle por qué se requiere el mantenimiento...">{{ old('descripcion_problema') }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-secondary">Limpiar</button>
            <button type="submit" class="btn-primary">Programar Servicio</button>
        </div>
    </form>
@endsection
