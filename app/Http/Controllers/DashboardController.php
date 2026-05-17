<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Categoria;
use App\Models\Estado;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEquipos = Equipo::count();
        $disponibles = Equipo::whereHas('ubicacion', function($q) {
            $q->where('nombre', 'Almacén General');
        })->whereHas('estado', function($q) {
            $q->where('nombre', '!=', 'Mantenimiento')->where('nombre', '!=', 'De Baja');
        })->count();

        $mantenimiento = Equipo::whereHas('estado', function($q) {
            $q->where('nombre', 'Mantenimiento');
        })->count();

        $enUso = Equipo::whereHas('ubicacion', function($q) {
            $q->where('nombre', '!=', 'Almacén General');
        })->whereHas('estado', function($q) {
            $q->where('nombre', '!=', 'Mantenimiento')->where('nombre', '!=', 'De Baja');
        })->count();

        $recentEquipos = Equipo::with(['categoria', 'estado', 'ubicacion'])
            ->latest()
            ->take(6)
            ->get();

        $categoriasStats = Categoria::withCount('equipos')->get();

        $upcomingMaintenances = \App\Models\Mantenimiento::with('equipo')
            ->whereIn('estado', ['Pendiente', 'En Proceso'])
            ->orderBy('fecha_programada', 'asc')
            ->take(5)
            ->get();

        return view('pages.dashboard', compact(
            'totalEquipos', 
            'enUso', 
            'disponibles', 
            'mantenimiento', 
            'recentEquipos',
            'categoriasStats',
            'upcomingMaintenances'
        ));
    }
}
