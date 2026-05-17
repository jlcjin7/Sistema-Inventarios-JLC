<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Mantenimiento;
use App\Models\Marca;
use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EquiposExport;
use App\Exports\MantenimientosExport;
use Illuminate\Support\Facades\Gate;

class ReporteController extends Controller
{
    public function index()
    {
        Gate::authorize('reports.view');
        $marcas = Marca::where('estado', true)->get();
        $ubicaciones = Ubicacion::where('estado', true)->get();
        return view('pages.reportes.index', compact('marcas', 'ubicaciones'));
    }

    public function inventarioPdf(Request $request)
    {
        Gate::authorize('reports.view');
        $query = Equipo::with(['categoria', 'ubicacion', 'estado', 'marca', 'modelo']);

        if ($request->filled('marca_id')) {
            $query->where('marca_id', $request->marca_id);
        }

        if ($request->filled('ubicacion_id')) {
            $query->where('ubicacion_id', $request->ubicacion_id);
        }

        $equipos = $query->get();
        
        $pdf = Pdf::loadView('reports.inventario', compact('equipos'))->setPaper('a4', 'landscape');
        
        $filename = 'inventario';
        if ($request->filled('marca_id')) $filename .= '_filtrado';
        
        return $pdf->download($filename . '_' . date('d_m_Y') . '.pdf');
    }

    public function inventarioExcel(Request $request)
    {
        Gate::authorize('reports.view');
        return Excel::download(new EquiposExport($request->marca_id, $request->ubicacion_id), 'inventario_' . date('d_m_Y') . '.xlsx');
    }

    public function mantenimientosExcel(Request $request)
    {
        Gate::authorize('reports.view');
        $mes = $request->input('mes', date('m'));
        $anio = $request->input('anio', date('Y'));
        
        return Excel::download(new MantenimientosExport($mes, $anio), 'mantenimientos_' . $mes . '_' . $anio . '.xlsx');
    }

    public function mantenimientosPdf(Request $request)
    {
        Gate::authorize('reports.view');
        $query = Mantenimiento::with(['equipo', 'tecnico'])->where('estado', 'Completado');
        
        $mes = $request->input('mes', date('m'));
        $anio = $request->input('anio', date('Y'));

        $mantenimientos = $query->whereMonth('fecha_realizada', $mes)
                               ->whereYear('fecha_realizada', $anio)
                               ->get();

        $pdf = Pdf::loadView('reports.mantenimientos', compact('mantenimientos', 'mes', 'anio'))
                  ->setPaper('a4', 'landscape');
                  
        return $pdf->download('reporte_mantenimientos_' . $mes . '_' . $anio . '.pdf');
    }
}
