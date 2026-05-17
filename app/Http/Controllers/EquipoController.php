<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Ubicacion;
use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('equipos.view');
        $query = Equipo::with(['categoria', 'marca', 'modelo', 'ubicacion', 'estado']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                  ->orWhere('codigo_interno', 'LIKE', "%{$search}%")
                  ->orWhere('serial', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }

        if ($request->filled('estado')) {
            $query->where('estado_id', $request->estado);
        }

        $equipos = $query->latest()->paginate(10);
        
        $categorias = Categoria::all();
        $estados = Estado::all();

        return view('pages.equipos.index', compact('equipos', 'categorias', 'estados'));
    }

    public function create()
    {
        Gate::authorize('equipos.create');
        $categorias = Categoria::where('estado', true)->get();
        $marcas = Marca::where('estado', true)->get();
        $ubicaciones = Ubicacion::where('estado', true)->get();
        $estados = Estado::all();
        
        return view('pages.equipos.create', compact('categorias', 'marcas', 'ubicaciones', 'estados'));
    }

    public function store(Request $request)
    {
        Gate::authorize('equipos.create');
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'codigo_interno' => 'required|string|max:50|unique:equipos',
            'serial' => 'required|string|max:100|unique:equipos',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
            'modelo_id' => 'required|exists:modelos,id',
            'ubicacion_id' => 'required|exists:ubicaciones,id',
            'estado_id' => 'required|exists:estados,id',
            'fecha_compra' => 'nullable|date',
            'fecha_garantia' => 'nullable|date',
            'costo' => 'nullable|numeric|min:0',
            'proveedor' => 'nullable|string|max:150',
            'descripcion' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $validated;
        $data['costo'] = $data['costo'] ?? 0.00;

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('equipos', 'public');
            $data['imagen'] = $path;
        }

        Equipo::create($data);

        return redirect()->route('dashboard')->with('success', 'Equipo registrado exitosamente.');
    }

    public function edit(Equipo $equipo)
    {
        Gate::authorize('equipos.edit');
        $categorias = Categoria::where('estado', true)->get();
        $marcas = Marca::where('estado', true)->get();
        $ubicaciones = Ubicacion::where('estado', true)->get();
        $estados = Estado::all();
        
        return view('pages.equipos.edit', compact('equipo', 'categorias', 'marcas', 'ubicaciones', 'estados'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        Gate::authorize('equipos.edit');
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'codigo_interno' => 'required|string|max:50|unique:equipos,codigo_interno,' . $equipo->id,
            'serial' => 'required|string|max:100|unique:equipos,serial,' . $equipo->id,
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
            'modelo_id' => 'required|exists:modelos,id',
            'ubicacion_id' => 'required|exists:ubicaciones,id',
            'estado_id' => 'required|exists:estados,id',
            'fecha_compra' => 'nullable|date',
            'fecha_garantia' => 'nullable|date',
            'costo' => 'nullable|numeric|min:0',
            'proveedor' => 'nullable|string|max:150',
            'descripcion' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $validated;
        $data['costo'] = $data['costo'] ?? 0.00;

        if ($request->hasFile('imagen')) {
            // Delete old image if exists
            if ($equipo->imagen && \Storage::disk('public')->exists($equipo->imagen)) {
                \Storage::disk('public')->delete($equipo->imagen);
            }
            $path = $request->file('imagen')->store('equipos', 'public');
            $data['imagen'] = $path;
        }

        $equipo->update($data);

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        Gate::authorize('equipos.delete');
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado correctamente.');
    }

    public function getModelosByMarca($marca_id)
    {
        $modelos = Modelo::where('marca_id', $marca_id)->where('estado', true)->get();
        return response()->json($modelos);
    }

    public function show(Equipo $equipo)
    {
        Gate::authorize('equipos.view');
        $equipo->load(['categoria', 'marca', 'modelo', 'ubicacion', 'estado', 'mantenimientos.tecnico']);
        return view('pages.equipos.show', compact('equipo'));
    }
}
