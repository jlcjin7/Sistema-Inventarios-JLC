<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UbicacionController extends Controller
{
    public function index()
    {
        Gate::authorize('equipos.manage');
        $ubicaciones = Ubicacion::withCount('equipos')->get();
        return view('pages.catalogos.ubicaciones', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'laboratorio' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        Ubicacion::create($validated);
        return back()->with('success', 'Ubicación creada correctamente.');
    }

    public function update(Request $request, Ubicacion $ubicacion)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'laboratorio' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'estado' => 'required|boolean',
        ]);

        $ubicacion->update($validated);
        return back()->with('success', 'Ubicación actualizada correctamente.');
    }

    public function destroy(Ubicacion $ubicacion)
    {
        Gate::authorize('equipos.manage');
        if ($ubicacion->equipos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar una ubicación con equipos asociados.');
        }
        $ubicacion->delete();
        return back()->with('success', 'Ubicación eliminada.');
    }
}
