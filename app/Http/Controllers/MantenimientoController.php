<?php

namespace App\Http\Controllers;

use App\Models\Mantenimiento;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MantenimientoController extends Controller
{
    public function index()
    {
        Gate::authorize('mantenimientos.view');
        // Solo servicios activos (no completados ni cancelados en esta vista principal)
        $mantenimientos = Mantenimiento::with(['equipo', 'tecnico'])
            ->whereIn('estado', ['Pendiente', 'En Proceso'])
            ->latest()
            ->paginate(10);
        return view('pages.mantenimientos.index', compact('mantenimientos'));
    }

    public function historial()
    {
        Gate::authorize('mantenimientos.view');
        // Todos los servicios finalizados o cancelados
        $mantenimientos = Mantenimiento::with(['equipo', 'tecnico'])
            ->whereIn('estado', ['Completado', 'Cancelado'])
            ->latest('fecha_realizada')
            ->paginate(15);
        return view('pages.mantenimientos.historial', compact('mantenimientos'));
    }

    public function create()
    {
        Gate::authorize('mantenimientos.create');
        $equipos = Equipo::all();
        $tecnicos = User::all(); 
        return view('pages.mantenimientos.create', compact('equipos', 'tecnicos'));
    }

    public function store(Request $request)
    {
        Gate::authorize('mantenimientos.create');
        $validated = $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'tecnico_id' => 'required|exists:users,id',
            'tipo_mantenimiento' => 'required|in:Preventivo,Correctivo,Predictivo',
            'fecha_programada' => 'required|date',
            'descripcion_problema' => 'nullable|string',
            'estado' => 'required|in:Pendiente,En Proceso,Completado,Cancelado',
        ]);

        $mantenimiento = Mantenimiento::create($validated);

        // Notificar al técnico asignado
        $tecnico = User::find($validated['tecnico_id']);
        if ($tecnico) {
            $tecnico->notify(new \App\Notifications\SystemNotification(
                'Nuevo Mantenimiento Asignado',
                'Se le ha asignado un nuevo mantenimiento ' . strtolower($validated['tipo_mantenimiento']) . ' programado para el ' . \Carbon\Carbon::parse($validated['fecha_programada'])->format('d/m/Y') . '.',
                'fas fa-tools',
                route('mantenimientos.edit', $mantenimiento->id)
            ));
        }

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento programado correctamente.');
    }

    public function edit(Mantenimiento $mantenimiento)
    {
        Gate::authorize('mantenimientos.edit');
        $equipos = Equipo::all();
        $tecnicos = User::all();
        return view('pages.mantenimientos.edit', compact('mantenimiento', 'equipos', 'tecnicos'));
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        Gate::authorize('mantenimientos.edit');
        $validated = $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'tecnico_id' => 'required|exists:users,id',
            'tipo_mantenimiento' => 'required|in:Preventivo,Correctivo,Predictivo',
            'fecha_programada' => 'required|date',
            'fecha_realizada' => 'nullable|date',
            'costo' => 'nullable|numeric|min:0',
            'descripcion_problema' => 'nullable|string',
            'solucion' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'estado' => 'required|in:Pendiente,En Proceso,Completado,Cancelado',
        ]);

        $data = $validated;
        $data['costo'] = $data['costo'] ?? 0.00;

        $mantenimiento->update($data);

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento actualizado correctamente.');
    }

    public function destroy(Mantenimiento $mantenimiento)
    {
        Gate::authorize('mantenimientos.delete');
        $mantenimiento->delete();
        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento eliminado.');
    }
}
