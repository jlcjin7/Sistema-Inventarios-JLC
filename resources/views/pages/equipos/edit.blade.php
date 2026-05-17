@extends('layouts.dashboard')

@section('title', 'Editar Equipo - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Editar Equipo: {{ $equipo->nombre }}</h1>
            <p>Modifique la información necesaria del equipo.</p>
        </div>
        <a href="{{ route('equipos.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <form action="{{ route('equipos.update', $equipo->id) }}" method="POST" enctype="multipart/form-data">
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

        <!-- Información General -->
        <div class="form-card">
            <div class="section-header">
                <i class="fas fa-info-circle"></i>
                <h3>Información General</h3>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="nombre">Nombre del Equipo</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej. Computadora Dell XPS" value="{{ old('nombre', $equipo->nombre) }}" required>
                </div>
                <div class="form-group">
                    <label for="codigo_interno">Código Interno</label>
                    <input type="text" id="codigo_interno" name="codigo_interno" class="form-control" placeholder="Ej. LAB-PC-001" value="{{ old('codigo_interno', $equipo->codigo_interno) }}" required>
                </div>
                <div class="form-group">
                    <label for="serial">Número de Serial</label>
                    <input type="text" id="serial" name="serial" class="form-control" placeholder="Ej. SN123456789" value="{{ old('serial', $equipo->serial) }}" required>
                </div>
                <div class="form-group">
                    <label for="categoria_id">Categoría</label>
                    <select id="categoria_id" name="categoria_id" class="form-control" required>
                        <option value="">Seleccione una categoría</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('categoria_id', $equipo->categoria_id) == $categoria->id ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Clasificación y Ubicación -->
        <div class="form-grid">
            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-tags"></i>
                    <h3>Clasificación Técnica</h3>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label for="marca_id">Marca</label>
                    <select id="marca_id" name="marca_id" class="form-control" required>
                        <option value="">Seleccione una marca</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}" {{ old('marca_id', $equipo->marca_id) == $marca->id ? 'selected' : '' }}>{{ $marca->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="modelo_id">Modelo</label>
                    <select id="modelo_id" name="modelo_id" class="form-control" required>
                        <option value="{{ $equipo->modelo_id }}">{{ $equipo->modelo->nombre }}</option>
                    </select>
                </div>
            </div>

            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Ubicación y Estado</h3>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label for="ubicacion_id">Ubicación</label>
                    <select id="ubicacion_id" name="ubicacion_id" class="form-control" required>
                        <option value="">Seleccione ubicación</option>
                        @foreach($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->id }}" {{ old('ubicacion_id', $equipo->ubicacion_id) == $ubicacion->id ? 'selected' : '' }}>{{ $ubicacion->nombre }} ({{ $ubicacion->laboratorio }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="estado_id">Estado Actual</label>
                    <select id="estado_id" name="estado_id" class="form-control" required>
                        @foreach($estados as $estado)
                            <option value="{{ $estado->id }}" {{ old('estado_id', $equipo->estado_id) == $estado->id ? 'selected' : '' }}>{{ $estado->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Imagen y Detalles Adicionales -->
        <div class="form-grid">
            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-image"></i>
                    <h3>Imagen del Equipo</h3>
                </div>
                <div class="image-upload-container">
                    <div id="image-preview" class="image-preview-placeholder" style="border-style: solid;">
                        @if($equipo->imagen)
                            <img src="{{ asset('storage/' . $equipo->imagen) }}" alt="Preview">
                        @else
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Sin imagen actual</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="imagen">Cambiar Imagen</label>
                        <input type="file" id="imagen" name="imagen" class="form-control" accept="image/*">
                        <small class="text-muted">Max. 2MB. Deje en blanco para mantener la actual.</small>
                    </div>
                </div>
            </div>

            <div class="form-card" style="margin-bottom: 0;">
                <div class="section-header">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <h3>Adquisición y Garantía</h3>
                </div>
                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                    <div class="form-group">
                        <label for="fecha_compra">Fecha Compra</label>
                        <input type="date" id="fecha_compra" name="fecha_compra" class="form-control" value="{{ old('fecha_compra', $equipo->fecha_compra) }}">
                    </div>
                    <div class="form-group">
                        <label for="fecha_garantia">Fecha Garantía</label>
                        <input type="date" id="fecha_garantia" name="fecha_garantia" class="form-control" value="{{ old('fecha_garantia', $equipo->fecha_garantia) }}">
                    </div>
                    <div class="form-group">
                        <label for="costo">Costo</label>
                        <input type="number" step="0.01" id="costo" name="costo" class="form-control" placeholder="0.00" value="{{ old('costo', $equipo->costo) }}">
                    </div>
                    <div class="form-group">
                        <label for="proveedor">Proveedor</label>
                        <input type="text" id="proveedor" name="proveedor" class="form-control" placeholder="Proveedor" value="{{ old('proveedor', $equipo->proveedor) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-card" style="margin-top: 2rem;">
            <div class="section-header">
                <i class="fas fa-comment-dots"></i>
                <h3>Observaciones</h3>
            </div>
            <div class="form-group full-width">
                <label for="descripcion">Descripción / Notas</label>
                <textarea id="descripcion" name="descripcion" class="form-control" rows="3" placeholder="Detalles técnicos adicionales...">{{ old('descripcion', $equipo->descripcion) }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('equipos.index') }}" class="btn-secondary">Cancelar</a>
            <button type="submit" class="btn-primary">Actualizar Equipo</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const marcaSelect = document.getElementById('marca_id');
        const modeloSelect = document.getElementById('modelo_id');
        const currentModeloId = "{{ old('modelo_id', $equipo->modelo_id) }}";
        
        function loadModelos(marcaId, selectedModeloId = null) {
            if (!marcaId) {
                modeloSelect.innerHTML = '<option value="">Seleccione una marca primero</option>';
                modeloSelect.disabled = true;
                return;
            }

            modeloSelect.innerHTML = '<option value="">Cargando modelos...</option>';
            modeloSelect.disabled = true;

            fetch(`/api/marcas/${marcaId}/modelos`)
                .then(response => response.json())
                .then(data => {
                    modeloSelect.innerHTML = '<option value="">Seleccione un modelo</option>';
                    data.forEach(modelo => {
                        const option = document.createElement('option');
                        option.value = modelo.id;
                        option.textContent = modelo.nombre;
                        if (selectedModeloId && modelo.id == selectedModeloId) {
                            option.selected = true;
                        }
                        modeloSelect.appendChild(option);
                    });
                    modeloSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error fetching modelos:', error);
                    modeloSelect.innerHTML = '<option value="">Error al cargar modelos</option>';
                });
        }

        marcaSelect.addEventListener('change', function() {
            loadModelos(this.value);
        });

        // Initialize with current brand models
        if (marcaSelect.value) {
            loadModelos(marcaSelect.value, currentModeloId);
        }

        // Image Preview
        const imagenInput = document.getElementById('imagen');
        const imagePreview = document.getElementById('image-preview');

        imagenInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    imagePreview.style.borderStyle = 'solid';
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endpush
