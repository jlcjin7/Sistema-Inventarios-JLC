<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MarcaController extends Controller
{
    public function index()
    {
        Gate::authorize('equipos.manage');
        $marcas = Marca::withCount(['equipos', 'modelos'])->get();
        return view('pages.catalogos.marcas', compact('marcas'));
    }

    public function store(Request $request)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:marcas',
        ]);

        Marca::create($validated);
        return back()->with('success', 'Marca creada correctamente.');
    }

    public function update(Request $request, Marca $marca)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:marcas,nombre,' . $marca->id,
            'estado' => 'required|boolean',
        ]);

        $marca->update($validated);
        return back()->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy(Marca $marca)
    {
        Gate::authorize('equipos.manage');
        if ($marca->equipos()->count() > 0 || $marca->modelos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar una marca con modelos o equipos asociados.');
        }
        $marca->delete();
        return back()->with('success', 'Marca eliminada.');
    }
}
