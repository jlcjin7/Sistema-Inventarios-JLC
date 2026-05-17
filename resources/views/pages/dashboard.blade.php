@extends('layouts.dashboard')

@section('title', 'Dashboard - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Dashboard</h1>
            <p>Resumen general del laboratorio</p>
        </div>
        @can('equipos.create')
        <a href="{{ route('equipos.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Registrar nuevo equipo
        </a>
        @endcan
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <x-stat-card label="Equipos totales" value="{{ $totalEquipos }}" desc="Todos los equipos registrados" icon="fa-laptop" colorClass="icon-blue" />
        <x-stat-card label="En uso" value="{{ $enUso }}" desc="{{ $totalEquipos > 0 ? round(($enUso / $totalEquipos) * 100, 1) : 0 }}% del total" icon="fa-tv" colorClass="icon-green" />
        <x-stat-card label="Disponibles" value="{{ $disponibles }}" desc="{{ $totalEquipos > 0 ? round(($disponibles / $totalEquipos) * 100, 1) : 0 }}% del total" icon="fa-check-circle" colorClass="icon-teal" />
        <x-stat-card label="En mantenimiento" value="{{ $mantenimiento }}" desc="{{ $totalEquipos > 0 ? round(($mantenimiento / $totalEquipos) * 100, 1) : 0 }}% del total" icon="fa-wrench" colorClass="icon-yellow" />
    </div>

    <!-- Charts and Maintenance -->
    <div class="dashboard-grid">
        <!-- Donut Chart Card -->
        <div class="card chart-card">
            <h3>Resumen por estado</h3>
            @php
                $pctUso = $totalEquipos > 0 ? round(($enUso / $totalEquipos) * 100, 1) : 0;
                $pctDisp = $totalEquipos > 0 ? round(($disponibles / $totalEquipos) * 100, 1) : 0;
                $pctMant = $totalEquipos > 0 ? round(($mantenimiento / $totalEquipos) * 100, 1) : 0;
                $endUso = $pctUso;
                $endDisp = $pctUso + $pctDisp;
            @endphp
            <div class="chart-container">
                <div class="donut-chart-placeholder" style="background: conic-gradient(var(--primary-color) 0% {{ $endUso }}%, var(--accent-color) {{ $endUso }}% {{ $endDisp }}%, #f59e0b {{ $endDisp }}% 100%);">
                    <div class="donut-center">
                        <strong>{{ $totalEquipos }}</strong>
                        <span>Total</span>
                    </div>
                </div>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="dot en-uso"></span>
                        <span>Operativos</span>
                        <span class="val">{{ $enUso }}</span>
                    </div>
                    <div class="legend-item">
                        <span class="dot disponible"></span>
                        <span>Disponibles</span>
                        <span class="val">{{ $disponibles }}</span>
                    </div>
                    <div class="legend-item">
                        <span class="dot mantenimiento"></span>
                        <span>Mantenimiento</span>
                        <span class="val">{{ $mantenimiento }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bar Chart Card -->
        <div class="card chart-card">
            <h3>Equipos por categoría</h3>
            <div class="bar-chart-list">
                @foreach($categoriasStats as $cat)
                <div class="bar-item">
                    <span class="bar-label">{{ $cat->nombre }}</span>
                    <div class="bar-track"><div class="bar-fill" style="width: {{ $totalEquipos > 0 ? ($cat->equipos_count / $totalEquipos) * 100 : 0 }}%;"></div></div>
                    <span class="bar-value">{{ $cat->equipos_count }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Maintenance List Card -->
        <div class="card list-card">
            <div class="card-header">
                <h3>Mantenimientos próximos</h3>
                <a href="{{ route('mantenimientos.index') }}" class="view-all">Ver todos</a>
            </div>
            <div class="maintenance-list">
                @forelse($upcomingMaintenances as $item)
                <div class="m-item" onclick="window.location='{{ route('mantenimientos.edit', $item->id) }}'" style="cursor: pointer;">
                    <div class="m-icon"><i class="fas fa-wrench"></i></div>
                    <div class="m-info">
                        <strong>{{ $item->equipo->nombre }}</strong>
                        <span>{{ $item->equipo->codigo_interno }}</span>
                    </div>
                    <div class="m-date">
                        <span>{{ $item->fecha_programada->format('d/m/Y') }}</span>
                        <span class="days {{ $item->fecha_programada->isPast() ? 'text-red' : 'text-blue' }}">
                            @if($item->fecha_programada->isPast())
                                Vencido
                            @else
                                En {{ now()->diffInDays($item->fecha_programada) }} días
                            @endif
                        </span>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 2rem; color: var(--text-muted); width: 100%;">
                    <i class="fas fa-calendar-check" style="font-size: 1.8rem; display: block; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                    No hay mantenimientos programados
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Table row -->
    <div class="dashboard-bottom-grid">
        <div class="card table-card">
            <div class="card-header">
                <h3>Equipos recientes</h3>
                <a href="{{ route('equipos.index') }}" class="view-all">Ver todos</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Ubicación</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEquipos as $equipo)
                        <tr>
                            <td><strong>{{ $equipo->codigo_interno }}</strong></td>
                            <td class="td-name">
                                @if($equipo->imagen)
                                    <img src="{{ asset('storage/' . $equipo->imagen) }}" alt="" class="table-img">
                                @else
                                    <div class="table-img-placeholder"><i class="fas fa-laptop"></i></div>
                                @endif
                                <a href="{{ route('equipos.show', $equipo->id) }}" style="text-decoration: none; color: var(--text-main); font-weight: 600;">
                                    {{ $equipo->nombre }}
                                </a>
                            </td>
                            <td>{{ $equipo->categoria->nombre }}</td>
                            <td>{{ $equipo->ubicacion->nombre }}</td>
                            <td>
                                <span class="badge" style="background: {{ $equipo->estado->color }}15; color: {{ $equipo->estado->color }};">
                                    {{ $equipo->estado->nombre }}
                                </span>
                            </td>
                            <td>{{ $equipo->created_at->format('d/m/Y') }}</td>
                            <td>
                                @can('equipos.edit')
                                <a href="{{ route('equipos.edit', $equipo->id) }}" style="color: var(--text-muted);"><i class="fas fa-edit"></i></a>
                                @else
                                <i class="fas fa-eye" style="color: var(--text-muted); cursor: pointer;" onclick="window.location='{{ route('equipos.show', $equipo->id) }}'"></i>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                                <i class="fas fa-box-open" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.5;"></i>
                                No hay equipos registrados todavía.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card actions-card">
            <h3>Accesos rápidos</h3>
            <div class="actions-grid">
                <a href="{{ route('equipos.create') }}" class="action-item">
                    <i class="fas fa-plus-square"></i>
                    <span>Registrar equipo</span>
                </a>
                <a href="{{ route('reportes.index') }}" class="action-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Generar reporte</span>
                </a>
                <a href="{{ route('reportes.inventario.excel') }}" class="action-item">
                    <i class="fas fa-download"></i>
                    <span>Exportar datos</span>
                </a>
                <a href="{{ route('equipos.index') }}" class="action-item">
                    <i class="fas fa-list-ul"></i>
                    <span>Ver inventario</span>
                </a>
            </div>
        </div>
    </div>
@endsection
