<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ConfiguracionController extends Controller
{
    public function index()
    {
        Gate::authorize('users.manage');
        // Si no existen configuraciones básicas, las creamos
        if (Configuracion::count() == 0) {
            Configuracion::set('site_name', 'LabInventory', 'general', 'text');
            Configuracion::set('site_description', 'Sistema de Gestión de Inventarios y Mantenimientos', 'general', 'text');
            Configuracion::set('institution_name', 'Laboratorio de Ingeniería', 'general', 'text');
            Configuracion::set('contact_email', 'admin@labinventory.com', 'contacto', 'text');
            Configuracion::set('primary_color', '#064e3b', 'apariencia', 'color');
        }

        $configuraciones = Configuracion::all()->groupBy('grupo');
        return view('pages.configuraciones.index', compact('configuraciones'));
    }

    public function update(Request $request)
    {
        Gate::authorize('users.manage');
        $data = $request->except(['_token', '_method']);
        
        foreach ($data as $clave => $valor) {
            Configuracion::where('clave', $clave)->update(['valor' => $valor]);
        }

        return back()->with('success', 'Configuración actualizada correctamente.');
    }
}
