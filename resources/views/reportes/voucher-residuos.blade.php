<!-- filepath: c:\laragon\www\scorpion\resources\views\reportes\voucher-residuos.blade.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Almacenamiento Temporal</title>
    <style>
        @page {
            size: 115mm 194mm;
            margin: 0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 0;
            width: 115mm;
            height: 194mm;
        }

        body {
            padding: 3mm;
        }

        .header {
            text-align: center;
            margin-bottom: 4mm;
        }

        .logo {
            width: 60mm;
            margin-bottom: 2mm;
        }

        .title {
            font-size: 11px;
            font-weight: bold;
            margin: 2mm 0;
            letter-spacing: 1px;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 2mm 0;
        }

        .datos-section {
            margin-bottom: 3mm;
        }

        .datos-row {
            margin-bottom: 1.5mm;
            line-height: 1.2;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            width: 35mm;
            font-size: 8px;
        }

        .value {
            display: inline-block;
            font-size: 8px;
        }

        .planta-value {
            border: 0.5px solid #000;
            padding: 1mm 2mm;
            display: inline-block;
            font-size: 8px;
        }

        .tabla-residuos {
            width: 100%;
            border-collapse: collapse;
            margin: 3mm 0;
        }

        .tabla-residuos th,
        .tabla-residuos td {
            border: 0.5px solid #000;
            padding: 1.5mm 1mm;
            text-align: center;
            font-size: 7px;
            line-height: 1.1;
        }

        .tabla-residuos th {
            background: #f5f5f5;
            font-weight: bold;
        }

        .tabla-residuos td:first-child {
            text-align: left;
            font-size: 7px;
        }

        .observaciones {
            margin: 3mm 0;
            font-size: 8px;
        }

        .obs-label {
            font-weight: bold;
            margin-bottom: 1mm;
            display: block;
        }

        .obs-box {
            border: 0.5px solid #000;
            padding: 2mm;
            min-height: 8mm;
            font-size: 7px;
            line-height: 1.2;
        }

        .footer {
            margin-top: 3mm;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-top: 0.5px solid #000;
            padding-top: 2mm;
        }

        .powered-section {
            font-size: 6px;
            line-height: 1.1;
        }

        .scorpion-logo {
            width: 20mm;
            margin-top: 1mm;
        }

        .qr-section {
            text-align: center;
        }

        .qr {
            width: 12mm;
            margin-bottom: 1mm;
        }

        .frase {
            font-size: 6px;
            font-style: italic;
            max-width: 25mm;
            line-height: 1.1;
            text-align: center;
        }

        @media print {
            body {
                padding: 2mm;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="https://magus-qa.com/scorpion/public/images/scorpion-white.png" class="logo" alt="Logo">
        <div class="title">ALMACENAMIENTO TEMPORAL</div>
    </div>

    <div class="datos-section">
        <div class="datos-row">
            <span class="label">Fecha:</span>
            <span class="value">{{ $fecha ?? '2025-08-28' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Hora:</span>
            <span class="value">{{ $hora ?? '21:04' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Origen:</span>
            <span class="value">{{ $origen ?? 'Recolección EO-RS' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Generador:</span>
            <span class="value">{{ $generador ?? 'Contratista' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Datos:</span>
            <span class="value">{{ $datos_generador ?? 'CONSTRUPLAN S.A.C.' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Planta:</span>
            <span class="value">{{ $planta ?? 'RAURA' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Área:</span>
            <span class="value">{{ $area ?? 'GERENCIA DE PLANTA' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Lugar:</span>
            <span class="value">{{ $lugar_especifico ?? 'TALLER MANT' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Vehículo:</span>
            <span class="value">{{ $vehiculo ?? 'CAMIONETA' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Placa:</span>
            <span class="value">{{ $placa ?? 'CBP-702' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Entregado:</span>
            <span class="value">{{ $entregado_por ?? 'JUANITO PEREZ' }}</span>
        </div>
        <div class="datos-row">
            <span class="label">Recepcionado:</span>
            <span class="value">{{ $recepcionado_por ?? 'RODRIGUEZ M.' }}</span>
        </div>
    </div>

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
            @if (isset($residuos) && count($residuos) > 0)
                @foreach ($residuos as $residuo)
                    <tr>
                        <td>{{ Str::limit($residuo['nombre'] ?? '', 25) }}</td>
                        <td>{{ $residuo['cantidad'] ?? '' }}</td>
                        <td>{{ $residuo['unidad'] ?? '' }}</td>
                        <td>{{ Str::limit($residuo['almacen_destino'] ?? '', 20) }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td>MAT. CONTAM. HIDROCARB.</td>
                    <td>120</td>
                    <td>Kg</td>
                    <td>ALM. TEMP. IND.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="observaciones">
        <span class="obs-label">Observaciones:</span>
        <div class="obs-box">{{ $observaciones ?? 'Cajas de cartón contaminados con aceite residual' }}</div>
    </div>

    <div class="footer">
        <div class="powered-section">
            <div>Powered by</div>
            <img src="https://magus-qa.com/scorpion/public/images/scorpion.png" class="scorpion-logo" alt="Scorpion">
        </div>
        <div class="qr-section">
            @if (isset($qr))
                <img src="data:image/png;base64,{{ $qr }}" class="qr" alt="QR">
            @endif
            <div class="frase">
                "El mundo cambia con tu ejemplo, no con tu opinión"
            </div>
        </div>
    </div>
</body>

</html>