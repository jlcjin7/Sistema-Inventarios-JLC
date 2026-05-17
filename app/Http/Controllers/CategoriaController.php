<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CategoriaController extends Controller
{
    public function index()
    {
        Gate::authorize('equipos.manage');
        $categorias = Categoria::withCount('equipos')->get();
        return view('pages.catalogos.categorias', compact('categorias'));
    }

    public function store(Request $request)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:categorias',
            'descripcion' => 'nullable|string',
        ]);

        Categoria::create($validated);
        return back()->with('success', 'Categoría creada correctamente.');
    }

    public function update(Request $request, Categoria $categoria)
    {
        Gate::authorize('equipos.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|string',
            'estado' => 'required|boolean',
        ]);

        $categoria->update($validated);
        return back()->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        Gate::authorize('equipos.manage');
        if ($categoria->equipos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar una categoría con equipos asociados.');
        }
        $categoria->delete();
        return back()->with('success', 'Categoría eliminada.');
    }
}
