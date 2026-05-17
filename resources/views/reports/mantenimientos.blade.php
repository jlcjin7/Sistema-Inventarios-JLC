<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Mantenimientos</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .header h1 { color: #4f46e5; margin: 0; font-size: 22px; }
        .header p { margin: 5px 0 0; color: #666; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f3f4f6; color: #374151; text-align: left; padding: 10px 8px; border-bottom: 1px solid #d1d5db; }
        td { padding: 8px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        .costo { font-weight: bold; color: #064e3b; }
        .footer { position: fixed; bottom: -10px; width: 100%; text-align: center; font-size: 9px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE MENSUAL DE SERVICIOS TÉCNICOS</h1>
        <p>Periodo: {{ Carbon\Carbon::create()->month((int)$mes)->translatedFormat('F') }} {{ $anio }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Fecha</th>
                <th width="20%">Equipo</th>
                <th width="10%">Tipo</th>
                <th width="15%">Técnico</th>
                <th width="35%">Solución Aplicada</th>
                <th width="10%">Costo</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($mantenimientos as $mant)
            @php $total += $mant->costo ?? 0; @endphp
            <tr>
                <td>{{ $mant->fecha_realizada->format('d/m/Y') }}</td>
                <td><strong>{{ $mant->equipo->nombre }}</strong><br><small>{{ $mant->equipo->codigo_interno }}</small></td>
                <td>{{ $mant->tipo_mantenimiento }}</td>
                <td>{{ $mant->tecnico->name }}</td>
                <td>{{ $mant->solucion }}</td>
                <td class="costo">${{ number_format($mant->costo, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f9fafb;">
                <td colspan="5" style="text-align: right; padding: 12px; font-weight: bold;">TOTAL INVERSIÓN:</td>
                <td class="costo" style="padding: 12px; font-size: 13px;">${{ number_format($total, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Generado automáticamente por {{ $global_config['site_name'] ?? 'LabInventory' }} el {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
