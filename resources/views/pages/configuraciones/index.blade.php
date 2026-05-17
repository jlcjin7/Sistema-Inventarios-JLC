@extends('layouts.dashboard')

@section('title', 'Configuración del Sistema - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Configuración General</h1>
            <p>Ajuste los parámetros globales, apariencia e información de la institución.</p>
        </div>
    </div>

    <form action="{{ route('configuracion.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: flex; flex-direction: column; gap: 2rem;">
            @foreach($configuraciones as $grupo => $items)
            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header" style="margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                    <i class="fas fa-{{ $grupo == 'general' ? 'cogs' : ($grupo == 'apariencia' ? 'palette' : 'envelope') }}" style="color: var(--accent-color);"></i>
                    <h3 style="text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">{{ ucfirst($grupo) }}</h3>
                </div>
                
                <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
                    @php
                        $nombres_espanol = [
                            'site_name' => 'Nombre del Sitio',
                            'site_description' => 'Descripción del Sistema',
                            'institution_name' => 'Nombre de la Institución',
                            'contact_email' => 'Correo de Contacto',
                            'primary_color' => 'Color Principal'
                        ];
                    @endphp
                    @foreach($items as $config)
                    <div class="form-group">
                        <label for="{{ $config->clave }}" style="font-weight: 700; color: var(--primary-color); display: block; margin-bottom: 0.5rem;">
                            {{ mb_strtoupper($nombres_espanol[$config->clave] ?? str_replace('_', ' ', $config->clave)) }}
                        </label>
                        @if($config->tipo == 'color')
                            <div style="display: flex; gap: 1rem; align-items: center;">
                                <input type="color" id="{{ $config->clave }}" name="{{ $config->clave }}" value="{{ $config->valor }}" style="height: 45px; width: 80px; padding: 4px; border-radius: 10px; border: 1px solid var(--border-color); cursor: pointer; background: #fff;">
                                <span style="font-family: monospace; color: var(--text-muted); font-weight: 600;">{{ $config->valor }}</span>
                            </div>
                        @elseif($config->tipo == 'text')
                            <input type="text" id="{{ $config->clave }}" name="{{ $config->clave }}" class="form-control" value="{{ $config->valor }}" placeholder="Escriba aquí...">
                        @else
                            <textarea id="{{ $config->clave }}" name="{{ $config->clave }}" class="form-control" rows="2" placeholder="Escriba aquí...">{{ $config->valor }}</textarea>
                        @endif
                        <small style="display: block; margin-top: 0.4rem; color: var(--text-muted); font-size: 0.75rem;">
                            Campo de configuración para {{ strtolower($nombres_espanol[$config->clave] ?? str_replace('_', ' ', $config->clave)) }}.
                        </small>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <div class="form-actions" style="margin-top: 3rem; background: #f8fafc; padding: 1.5rem; border-radius: 16px; border: 1px solid var(--border-color); display: flex; justify-content: flex-end;">
            <button type="submit" class="btn-primary" style="padding: 0.85rem 3rem; font-size: 1rem; box-shadow: 0 4px 12px var(--primary-color)30;">
                <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Aplicar Cambios Globales
            </button>
        </div>
    </form>
@endsection
