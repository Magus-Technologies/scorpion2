<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Programa de Recolección de Residuos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f4f4f4;
        }

        .header {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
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
                    PROGRAMA DE RECOLECCIÓN DE RESIDUOS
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

    <table width="100%">
        <tr>
            <!-- Logo -->
            <td style="width: 20%; text-align: center; border: none;">
                Empresa / Compañía: {{ $empresa ?? '' }}
            </td>
            <!-- Título centrado -->
            <td style="width: 60%; text-align: center; border: none;">
                Planta / Instalación: {{ $planta ?? '' }}
            </td>
            <!-- Información de Código, Versión y Fecha -->
            <td style="width: 20%; text-align: right; font-size: 12px; padding: 0px;border: none;">
                Área: {{ $area ?? '' }}
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>CÓDIGO</th>
                <th>PUNTO DE ACOPIO</th>
                <th>FRECUENCIA</th>
                <th>L</th>
                <th>M</th>
                <th>M</th>
                <th>J</th>
                <th>V</th>
                <th>S</th>
                <th>D</th>
                <th>DETALLES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($acopios as $acopio)
                <tr>
                    <td>{{ $acopio->codigo }}</td>
                    <td>{{ $acopio->descripcion }}</td>
                    <td>{{ $acopio->frecuencia }}</td>
                    <td>{{ $acopio->lun == 1 ? 'X' : '' }}</td>
                    <td>{{ $acopio->mar == 1 ? 'X' : '' }}</td>
                    <td>{{ $acopio->mie == 1 ? 'X' : '' }}</td>
                    <td>{{ $acopio->jue == 1 ? 'X' : '' }}</td>
                    <td>{{ $acopio->vie == 1 ? 'X' : '' }}</td>
                    <td>{{ $acopio->sab == 1 ? 'X' : '' }}</td>
                    <td>{{ $acopio->dom == 1 ? 'X' : '' }}</td>
                    <td>{{ $acopio->detalles ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
