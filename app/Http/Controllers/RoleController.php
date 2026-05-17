<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RoleController extends Controller
{
    public function index()
    {
        Gate::authorize('users.manage');
        $roles = Role::withCount('users')->get();
        return view('pages.roles.index', compact('roles'));
    }

    public function create()
    {
        Gate::authorize('users.manage');
        $permissions = Permission::all()->groupBy(function($p) {
            return explode('.', $p->nombre)[0];
        });
        return view('pages.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        Gate::authorize('users.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:roles',
            'descripcion' => 'nullable|string',
            'permissions' => 'required|array',
        ]);

        $role = Role::create([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
        ]);

        $role->permissions()->sync($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente.');
    }

    public function edit(Role $role)
    {
        Gate::authorize('users.manage');
        $permissions = Permission::all()->groupBy(function($p) {
            return explode('.', $p->nombre)[0];
        });
        $role->load('permissions');
        return view('pages.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        Gate::authorize('users.manage');
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:roles,nombre,' . $role->id,
            'descripcion' => 'nullable|string',
            'permissions' => 'required|array',
        ]);

        $role->update([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
        ]);

        $role->permissions()->sync($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy(Role $role)
    {
        Gate::authorize('users.manage');
        if ($role->users()->count() > 0) {
            return back()->with('error', 'No puedes eliminar un rol que tiene usuarios asignados.');
        }
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Rol eliminado.');
    }
}
