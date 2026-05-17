<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EstadoController extends Controller
{
    public function index()
    {
        Gate::authorize('equipos.manage');
        $estados = Estado::withCount('equipos')->get();
        return view('pages.catalogos.estados', compact('estados'));
    }

    public function store(Request $request)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:estados',
            'color' => 'required|string|max:7',
            'descripcion' => 'nullable|string',
        ]);

        Estado::create($validated);
        return back()->with('success', 'Estado creado correctamente.');
    }

    public function update(Request $request, Estado $estado)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:estados,nombre,' . $estado->id,
            'color' => 'required|string|max:7',
            'descripcion' => 'nullable|string',
        ]);

        $estado->update($validated);
        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(Estado $estado)
    {
        Gate::authorize('equipos.manage');
        if ($estado->equipos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar un estado que está siendo usado por equipos.');
        }
        $estado->delete();
        return back()->with('success', 'Estado eliminado.');
    }
}
