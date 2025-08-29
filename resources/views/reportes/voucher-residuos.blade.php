<!-- filepath: resources/views/modules/almacen/voucherPdf.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Almacenamiento Temporal</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0; padding: 0; }
        .logo { width: 180px; }
        .header { text-align: center; margin-bottom: 10px; }
        .title { font-size: 22px; font-weight: bold; margin: 10px 0 10px 0; letter-spacing: 1px; }
        .datos { width: 100%; margin-bottom: 10px; }
        .datos td { padding: 2px 6px; vertical-align: top; }
        .datos-label { font-weight: bold; }
        .section { margin-bottom: 8px; }
        .tabla-residuos { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .tabla-residuos th, .tabla-residuos td { border: 1px solid #222; padding: 4px 6px; text-align: center; font-size: 13px; }
        .tabla-residuos th { background: #f5f5f5; font-weight: bold; }
        .observaciones { margin-top: 10px; font-size: 13px; }
        .observaciones-label { font-weight: bold; }
        .footer { margin-top: 20px; text-align: center; font-size: 11px; color: #555; }
        .qr { width: 70px; }
        .powered { font-size: 11px; color: #888; margin-top: 10px; }
        .row { display: flex; justify-content: space-between; }
        .col { width: 48%; }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://magus-qa.com/scorpion/public/images/scorpion-white.png" class="logo" alt="Logo">
        <div class="title">ALMACENAMIENTO TEMPORAL</div>
    </div>

    <table class="datos" style="margin-bottom:0;">
        <tr>
            <td class="datos-label">Fecha:</td>
            <td>{{ $fecha }}</td>
            <td class="datos-label">Hora:</td>
            <td>{{ $hora }}</td>
        </tr>
        <tr>
            <td class="datos-label">Origen:</td>
            <td>{{ $origen }}</td>
            <td class="datos-label">Generador:</td>
            <td>{{ $generador }}</td>
        </tr>
        <tr>
            <td class="datos-label">Datos:</td>
            <td>{{ $datos_generador }}</td>
            <td class="datos-label">Planta / Instalación:</td>
            <td>{{ $planta }}</td>
        </tr>
        <tr>
            <td class="datos-label">Área:</td>
            <td>{{ $area }}</td>
            <td class="datos-label">Lugar:</td>
            <td>{{ $lugar_especifico }}</td>
        </tr>
        <tr>
            <td class="datos-label">Vehículo:</td>
            <td>{{ $vehiculo }}</td>
            <td class="datos-label">Placa:</td>
            <td>{{ $placa }}</td>
        </tr>
        <tr>
            <td class="datos-label">Entregado por:</td>
            <td>{{ $entregado_por }}</td>
            <td class="datos-label">Recepcionado por:</td>
            <td>{{ $recepcionado_por }}</td>
        </tr>
    </table>

    <table class="tabla-residuos">
        <thead>
            <tr>
                <th>RESIDUO</th>
                <th>CANT</th>
                <th>U.M.</th>
                <th>ALMACÉN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($residuos as $residuo)
                <tr>
                    <td style="text-align:left;">{{ $residuo['nombre'] ?? '' }}</td>
                    <td>{{ $residuo['cantidad'] ?? '' }}</td>
                    <td>{{ $residuo['unidad'] ?? '' }}</td>
                    <td>{{ $residuo['almacen_destino'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="observaciones">
        <span class="observaciones-label">Observaciones:</span>
        <span>{{ $observaciones }}</span>
    </div>

    <div class="row" style="margin-top:20px;">
        <div class="col powered">
            Powered by<br>
            <img src="https://magus-qa.com/scorpion/public/images/scorpion.png" style="width:90px;">
        </div>
        <div class="col" style="text-align:right;">
            @if(isset($qr))
                <img src="data:image/png;base64,{{ $qr }}" class="qr">
            @endif
            <div style="font-style:italic; font-size:12px; margin-top:5px;">
                "El mundo cambia con tu ejemplo, no con tu opinión"
            </div>
        </div>
    </div>
</body>
</html>