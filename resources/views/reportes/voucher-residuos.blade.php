<!-- filepath: c:\laragon\www\scorpion\resources\views\reportes\voucher-residuos.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Almacenamiento Temporal</title>
    <style>
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 12px; 
            margin: 0; 
            padding: 15px; 
            line-height: 1.2;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .logo { 
            width: 120px; 
            margin-bottom: 5px;
        }
        .title { 
            font-size: 18px; 
            font-weight: bold; 
            margin: 5px 0; 
            letter-spacing: 1px; 
        }
        .section {
            margin-bottom: 15px;
        }
        .datos-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            align-items: center;
        }
        .datos-item {
            display: flex;
            align-items: center;
        }
        .datos-label { 
            font-weight: bold; 
            margin-right: 8px;
            min-width: 80px;
        }
        .datos-value {
            border-bottom: 1px solid #000;
            min-width: 100px;
            padding: 2px 5px;
        }
        .planta-box {
            border: 1px solid #000;
            padding: 2px 5px;
            display: inline-block;
        }
        .entregado-section {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
        }
        .entregado-item {
            display: flex;
            align-items: center;
        }
        .entregado-label {
            font-weight: bold;
            margin-right: 10px;
        }
        .entregado-value {
            border-bottom: 1px solid #000;
            min-width: 120px;
            padding: 2px 5px;
        }
        .tabla-residuos { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0;
            border: 2px solid #000;
        }
        .tabla-residuos th, .tabla-residuos td { 
            border: 1px solid #000; 
            padding: 8px 4px; 
            text-align: center; 
            font-size: 11px; 
            font-weight: bold;
        }
        .tabla-residuos th { 
            background: #f0f0f0; 
            font-weight: bold; 
        }
        .observaciones { 
            margin: 20px 0; 
            font-size: 12px; 
        }
        .observaciones-label { 
            font-weight: bold; 
            margin-right: 10px;
        }
        .observaciones-line {
            border-bottom: 1px solid #000;
            min-height: 20px;
            display: inline-block;
            min-width: 300px;
        }
        .footer { 
            margin-top: 30px; 
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .powered { 
            font-size: 10px; 
            color: #666; 
        }
        .scorpion-logo {
            width: 80px;
            margin-top: 5px;
        }
        .qr { 
            width: 60px; 
        }
        .frase {
            font-size: 10px;
            font-style: italic;
            text-align: center;
            margin-top: 5px;
            max-width: 120px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://magus-qa.com/scorpion/public/images/ecotrack-logo.png" class="logo" alt="Logo">
        <div class="title">ALMACENAMIENTO TEMPORAL</div>
    </div>

    <div class="section">
        <div class="datos-row">
            <div class="datos-item">
                <span class="datos-label">Fecha:</span>
                <span class="datos-value">{{ $fecha ?? '2025-08-27' }}</span>
            </div>
            <div class="datos-item">
                <span class="datos-label">Hora:</span>
                <span class="datos-value">{{ $hora ?? '' }}</span>
            </div>
        </div>
        
        <div class="datos-row">
            <div class="datos-item">
                <span class="datos-label">Origen:</span>
                <span class="datos-value">{{ $origen ?? 'Recolección EO-RS' }}</span>
            </div>
            <div class="datos-item">
                <span class="datos-label">Generador:</span>
                <span class="datos-value">{{ $generador ?? '' }}</span>
            </div>
        </div>
        
        <div class="datos-row">
            <div class="datos-item">
                <span class="datos-label">Datos:</span>
                <span class="datos-value">{{ $datos_generador ?? '' }}</span>
            </div>
            <div class="datos-item">
                <span class="datos-label">Planta / Instalación:</span>
                <span class="planta-box">{{ $planta ?? 'RAURA' }}</span>
            </div>
        </div>
        
        <div class="datos-row">
            <div class="datos-item">
                <span class="datos-label">Área:</span>
                <span class="datos-value">{{ $area ?? 'GERENCIA DE PLANTA' }}</span>
            </div>
            <div class="datos-item">
                <span class="datos-label">Lugar:</span>
                <span class="datos-value">{{ $lugar_especifico ?? 'TALLER MANT MECANICO' }}</span>
            </div>
        </div>
        
        <div class="datos-row">
            <div class="datos-item">
                <span class="datos-label">Vehículo:</span>
                <span class="datos-value">{{ $vehiculo ?? 'BARANDA' }}</span>
            </div>
            <div class="datos-item">
                <span class="datos-label">Placa:</span>
                <span class="datos-value">{{ $placa ?? 'CBP-702' }}</span>
            </div>
        </div>
    </div>

    <div class="entregado-section">
        <div class="entregado-item">
            <span class="entregado-label">Entregado por:</span>
            <span class="entregado-value">{{ $entregado_por ?? 'yuri' }}</span>
        </div>
        <div class="entregado-item">
            <span class="entregado-label">Recepcionado por:</span>
            <span class="entregado-value">{{ $recepcionado_por ?? '' }}</span>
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
            @if(isset($residuos) && count($residuos) > 0)
                @foreach($residuos as $residuo)
                    <tr>
                        <td style="text-align:left;">{{ $residuo['nombre'] ?? '' }}</td>
                        <td>{{ $residuo['cantidad'] ?? '' }}</td>
                        <td>{{ $residuo['unidad'] ?? '' }}</td>
                        <td>{{ $residuo['almacen_destino'] ?? '' }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td style="text-align:left;">MATERIALES CONTAMINADOS CON HIDROCARBUROS</td>
                    <td>120</td>
                    <td>Kilogramos</td>
                    <td>ALMACÉN TEMPORAL DE RESIDUOS INDUSTRIALES</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="observaciones">
        <span class="observaciones-label">Observaciones:</span>
        <span class="observaciones-line">{{ $observaciones ?? 'Cajas de cartón contaminados con aceite residual' }}</span>
    </div>

    <div class="footer">
        <div>
            <div class="powered">Powered by</div>
            <img src="https://magus-qa.com/scorpion/public/images/scorpion.png" class="scorpion-logo" alt="Scorpion">
        </div>
        <div style="text-align: center;">
            @if(isset($qr))
                <img src="data:image/png;base64,{{ $qr }}" class="qr" alt="QR">
            @endif
            <div class="frase">
                "El mundo cambia con tu ejemplo, no con tu opinión"
            </div>
        </div>
    </div>
</body>
</html>