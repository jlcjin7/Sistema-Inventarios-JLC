<?php

namespace App\Exports;

use App\Models\Equipo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EquiposExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $marca_id;
    protected $ubicacion_id;

    public function __construct($marca_id = null, $ubicacion_id = null)
    {
        $this->marca_id = $marca_id;
        $this->ubicacion_id = $ubicacion_id;
    }

    public function collection()
    {
        $query = Equipo::with(['categoria', 'ubicacion', 'marca', 'modelo', 'estado']);
        
        if ($this->marca_id) {
            $query->where('marca_id', $this->marca_id);
        }
        
        if ($this->ubicacion_id) {
            $query->where('ubicacion_id', $this->ubicacion_id);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            ['INVENTARIO GENERAL'],
            ['Reporte de Inventario General - Generado el ' . date('d/m/Y H:i')],
            [],
            [
                'Código',
                'Nombre del Equipo',
                'Categoría',
                'Ubicación',
                'Marca/Modelo',
                'Estado'
            ]
        ];
    }

    public function map($equipo): array
    {
        return [
            $equipo->codigo_interno,
            $equipo->nombre,
            $equipo->categoria->nombre,
            $equipo->ubicacion->nombre . ' (' . $equipo->ubicacion->laboratorio . ')',
            $equipo->marca->nombre . ' / ' . $equipo->modelo->nombre,
            $equipo->estado->nombre
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '064E3B']]],
            2 => ['font' => ['italic' => true, 'size' => 11, 'color' => ['rgb' => '555555']]],
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '064E3B']
                ]
            ],
        ];
    }
}

