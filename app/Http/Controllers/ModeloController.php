<?php

namespace App\Http\Controllers;

use App\Models\Modelo;
use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ModeloController extends Controller
{
    public function index()
    {
        Gate::authorize('equipos.manage');
        $modelos = Modelo::with(['marca'])->withCount('equipos')->get();
        $marcas = Marca::where('estado', true)->get();
        return view('pages.catalogos.modelos', compact('modelos', 'marcas'));
    }

    public function store(Request $request)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'nombre' => 'required|string|max:100',
        ]);

        Modelo::create($validated);
        return back()->with('success', 'Modelo creado correctamente.');
    }

    public function update(Request $request, Modelo $modelo)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'nombre' => 'required|string|max:100',
            'estado' => 'required|boolean',
        ]);

        $modelo->update($validated);
        return back()->with('success', 'Modelo actualizado correctamente.');
    }

    public function destroy(Modelo $modelo)
    {
        Gate::authorize('equipos.manage');
        if ($modelo->equipos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar un modelo con equipos asociados.');
        }
        $modelo->delete();
        return back()->with('success', 'Modelo eliminado.');
    }
}
