<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0; }
        body {
            margin: 0;
            padding: 0;
            width: 80mm;
            min-width: 80mm;
            max-width: 80mm;
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            color: #222;
            background: #fff;
        }
        .voucher {
            width: 80mm;
            margin: 0 auto;
            padding: 10px 0 0 0;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 6px;
        }
        .header-logo {
            max-width: 32mm;
            max-height: 32mm;
            width: auto;
            height: auto;
            display: inline-block;
            margin: 0 auto;
            object-fit: contain;
        }
        h2 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 7px;
            margin-top: 5px;
            letter-spacing: 1px;
            text-align: center;
        }
        .fields {
            text-align: left;
            margin-bottom: 12px;
            padding-left: 3mm;
        }
        .fields .label {
            font-weight: bold;
            color: #444;
            width: 29mm;
            display: inline-block;
        }
        .fields div {
            margin-bottom: 2px;
        }
        table {
            width: 95%;
            margin: 0 auto 10px auto;
            border-collapse: collapse;
            font-size: 9.5px;
            background: #fafafa;
        }
        th {
            border-bottom: 1px solid #555;
            padding: 4px 0;
            text-align: center;
            font-size: 9.5px;
            background: #f0f0f0;
        }
        td {
            border-bottom: 1px dashed #bbb;
            padding: 2px 2px;
            text-align: center;
        }
        .residuo-datos-row td {
            font-size: 9.5px;
            text-align: center;
        }
        .firma {
            margin-top: 28px;
            width: 95%;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }
        .firma-block {
            margin-bottom: 30px;
        }
        .linea {
            margin-top: 16px;
            border-top: 1px solid #444;
            width: 60mm;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 3px;
        }
        .voucher table tbody tr td {
            border-bottom: 1px dashed #d0d0d0;
        }
    </style>
</head>
<body>
    <div class="voucher">
        <div class="logo-container">
            <img src="{{ asset('images/scorpion.png') }}" class="header-logo" alt="Logo">
        </div>
        <h2>ALMACENAMIENTO TEMPORAL RS</h2>
        <div class="fields">
            <div><span class="label">Fecha:</span> {{ $data['fecha'] ?? '' }}</div>
            <div><span class="label">Hora:</span> {{ $data['hora'] ?? '' }}</div>
            <div><span class="label">Origen:</span> {{ $data['origen'] ?? '' }}</div>
            <div><span class="label">Generador:</span> {{ $data['generador'] ?? '' }}</div>
            <div><span class="label">Datos:</span> {{ $data['datos_generador'] ?? '' }}</div>
            <div><span class="label">Área:</span> {{ $data['area'] ?? '' }}</div>
            <div><span class="label">Lugar:</span> {{ $data['lugar_especifico'] ?? '' }}</div>
            <div><span class="label">Vehículo:</span> {{ $data['vehiculo'] ?? '' }}</div>
            <div><span class="label">Placa:</span> {{ $data['placa'] ?? '' }}</div>
            <div><span class="label">Entregado por:</span> {{ $data['entregado_por'] ?? '' }}</div>
            <div><span class="label">Recepcionado por:</span> {{ $data['recepcionado_por'] ?? '' }}</div>
            <div><span class="label">Obs:</span> {{ $data['observaciones'] ?? '' }}</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:32%;">RESIDUO</th>
                    <th style="width:10%;">CANT</th>
                    <th style="width:13%;">U.M.</th>
                    <th style="width:15%;">ALMACÉN</th>
                </tr>
            </thead>
            <tbody>
                @isset($data['residuos'])
                    @foreach ($data['residuos'] as $residuo)
                        <tr class="residuo-datos-row">
                            <td>{{ $residuo['nombre'] ?? '' }}</td>
                            <td>{{ $residuo['cantidad'] ?? '' }}</td>
                            <td>{{ $residuo['unidad'] ?? '' }}</td>
                            <td>{{ $residuo['almacen_destino'] ?? '' }}</td>
                        </tr>
                    @endforeach
                @endisset
            </tbody>
        </table>
        <div class="firma">
            <div class="firma-block">
                <div class="linea"></div>
                <div>Entregado por</div>
            </div>
            <div class="firma-block">
                <div class="linea"></div>
                <div>Recepcionado por</div>
            </div>
        </div>
    </div>
</body>
</html>