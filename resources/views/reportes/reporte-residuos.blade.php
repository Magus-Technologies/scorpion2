<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 25px 15px 15px 15px;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            color: #222;
            background: #fff;
            width: 100%;
            margin: 0;
        }

        .header {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
        }




        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th {
            background: #eaeaef;
            font-weight: bold;
            border: 1px solid #888;
            padding: 5px 2px;
            font-size: 11px;
            text-align: center;
        }

        td {
            border: 1px solid #888;
            padding: 4px 2px;
            font-size: 11px;
            text-align: center;
        }

        .row-item {
            text-align: center;
        }

        .row-text-left {
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="header">
        <table width="100%">
            <tr>
                <!-- Logo -->
                <td style="width: 20%; text-align: center; border: none;">
                    <img src="{{ asset('images/scorpion.png') }}" style="width: 150px;" alt="">
                </td>
                <!-- Título centrado -->
                <td style="width: 60%; text-align: center; font-size: 18px; font-weight: bold;border: none;">
                    REPORTE DE ALMACENAMIENTO TEMPORAL DE RESIDUOS
                </td>
                <!-- Información de Código, Versión y Fecha -->
                <td style="width: 20%; text-align: right; font-size: 12px; padding: 0px;border: none;">
                    <table style="border: none;">
                        <tr>
                            <td><strong>Código:</strong> XYZ-123</td>
                        </tr>
                        <tr>
                            <td><strong>Versión:</strong> 1.0</td>
                        </tr>
                        <tr>
                            <td><strong>Fecha:</strong> {{ date('d/m/Y') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
    <table>
        <thead>
            <tr>
                <th>ITEM</th>
                <th>FECHA</th>
                <th>RESPONSABLE</th>
                <th>ALMACÉN</th>
                <th>POR PELIGROSIDAD</th>
                <th>POR VALORIZACIÓN</th>
                <th>NOMBRE DEL RESIDUO</th>
                <th>CANTIDAD</th>
                <th>U.M.</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $row)
                <tr>
                    <td class="row-item">{{ $i + 1 }}</td>
                    <td class="row-item">{{ $row['fecha'] }}</td>
                    <td class="row-item">{{ $row['responsable'] }}</td>
                    <td class="row-item">{{ $row['almacen'] }}</td>
                    <td class="row-item">{{ $row['por_peligrosidad'] }}</td>
                    <td class="row-item">{{ $row['por_valorizacion'] }}</td>
                    <td class="row-text-left">{{ $row['nombre'] }}</td>
                    <td class="row-item">{{ $row['cantidad'] }}</td>
                    <td class="row-item">{{ $row['unidad'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
