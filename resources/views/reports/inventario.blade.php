<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventario General</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #064e3b; padding-bottom: 10px; }
        .header h1 { color: #064e3b; margin: 0; font-size: 24px; }
        .header p { margin: 5px 0 0; color: #666; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        th { background-color: #f3f4f6; color: #374151; text-align: left; padding: 10px 8px; border-bottom: 1px solid #d1d5db; font-size: 12px; }
        td { padding: 8px; border-bottom: 1px solid #e5e7eb; word-wrap: break-word; }
        .footer { position: fixed; bottom: -10px; width: 100%; text-align: center; font-size: 9px; color: #9ca3af; }
        .badge { padding: 2px 6px; border-radius: 4px; background: #f3f4f6; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ mb_strtoupper($global_config['site_name'] ?? 'LABINVENTORY') }}</h1>
        <p>Reporte de Inventario General - Generado el {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Código</th>
                <th width="25%">Nombre del Equipo</th>
                <th width="15%">Categoría</th>
                <th width="20%">Ubicación</th>
                <th width="15%">Marca/Modelo</th>
                <th width="10%">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipos as $equipo)
            <tr>
                <td><strong>{{ $equipo->codigo_interno }}</strong></td>
                <td>{{ $equipo->nombre }}</td>
                <td>{{ $equipo->categoria->nombre }}</td>
                <td>{{ $equipo->ubicacion->nombre }}<br><small style="color: #666;">{{ $equipo->ubicacion->laboratorio }}</small></td>
                <td>{{ $equipo->marca->nombre }}<br>{{ $equipo->modelo->nombre }}</td>
                <td>{{ $equipo->estado->nombre }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Este documento es un reporte oficial generado por {{ $global_config['site_name'] ?? 'LabInventory' }}.
    </div>
</body>
</html>
