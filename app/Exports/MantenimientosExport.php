<?php

namespace App\Exports;

use App\Models\Mantenimiento;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class MantenimientosExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $mes;
    protected $anio;

    public function __construct($mes, $anio)
    {
        $this->mes = $mes;
        $this->anio = $anio;
    }

    public function collection()
    {
        $mantenimientos = Mantenimiento::with(['equipo', 'tecnico'])
            ->where('estado', 'Completado')
            ->whereMonth('fecha_realizada', $this->mes)
            ->whereYear('fecha_realizada', $this->anio)
            ->get();

        $total = $mantenimientos->sum('costo');

        $totalRow = new \stdClass();
        $totalRow->is_total = true;
        $totalRow->total = $total;

        $mantenimientos->push($totalRow);

        return $mantenimientos;
    }

    public function headings(): array
    {
        $nombreMes = Carbon::create()->month((int)$this->mes)->translatedFormat('F');
        return [
            ['REPORTE MENSUAL DE SERVICIOS TÉCNICOS'],
            ['Periodo: ' . ucfirst($nombreMes) . ' ' . $this->anio],
            [],
            [
                'Fecha',
                'Equipo',
                'Tipo',
                'Técnico',
                'Solución Aplicada',
                'Costo'
            ]
        ];
    }

    public function map($mant): array
    {
        if (isset($mant->is_total)) {
            return [
                '',
                '',
                '',
                '',
                'TOTAL INVERSIÓN:',
                '$' . number_format($mant->total, 2)
            ];
        }

        return [
            $mant->fecha_realizada->format('d/m/Y'),
            $mant->equipo->nombre . ' (' . $mant->equipo->codigo_interno . ')',
            $mant->tipo_mantenimiento,
            $mant->tecnico->name,
            $mant->solucion,
            '$' . number_format($mant->costo, 2)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        return [
            1 => ['font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '4F46E5']]],
            2 => ['font' => ['italic' => true, 'size' => 11, 'color' => ['rgb' => '555555']]],
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F46E5']
                ]
            ],
            $highestRow => [
                'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '064E3B']],
            ],
        ];
    }
}


