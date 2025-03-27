<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orden de Trabajo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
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
                    ORDEN DE TRABAJO {{$orden->orden_numero}}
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


    <div style="width: 100%; height: auto;">
        <div style="width: 60%; float: left;">
            <table>
                <tr>
                    <td style="border: none;"><strong>EMPRESA / COMPAÑÍA:</strong></td>
                    <td> {{ $servicio->cotizacion->empresa_compania }}</td>
                </tr>
                <tr>
                    <td style="border: none;"><strong>PLANTA / INSTALACIÓN:</strong></td>
                    <td>{{ $servicio->cotizacion->planta_instalacion }}</td>
                </tr>
                <tr>
                    <td style="border: none;"><strong>VEHÍCULO ASIGNADO:</strong></td>
                    <td>{{ $orden->vehiculo->placa ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div style="width: 30%; float: right;">
            <table>
                <tr>
                    <td style="border: none;"><strong>FECHA:</strong></td>
                    <td>{{ $orden->fecha_ejecucion }}</td>
                </tr>
                <tr>
                    <td style="border: none;"><strong>TURNO:</strong></td>
                    <td>{{ $orden->turno }}</td>
                </tr>
                <tr>
                    <td style="border: none;"><strong>HORA DE INICIO:</strong></td>
                    <td>{{ $orden->hora_inicio }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div style="clear: both;"></div> <!-- Para evitar que el siguiente contenido se superponga -->

    <table width="100%" border="1" cellspacing="0" cellpadding="6">
        <thead>
            <tr style="text-align: center;">
                <th colspan="4" style="background-color: #ddd; text-align: center;">PERSONAL PARTICIPABTE EN LA
                    ACTIVIDAD</th>
            </tr>
        </thead>
        <tbody>
            <tr style="text-align: center; font-weight: bold;">
                <th style="background-color: #ddd; text-align: center;">Función</th>
                <th style="background-color: #ddd; text-align: center;">Nombre</th>
                <th style="background-color: #ddd; text-align: center;">Puesto</th>
                <th style="background-color: #ddd; text-align: center;">firma</th>
            </tr>
            <tr>
                <td>Supervisor</td>
                <td>{{ $supervisor->nombre_completo }}</td>
                <td>{{ $supervisor->cargo }}</td>
                <td><img src="{{ $supervisor->firma ? env('APP_URL') . '/' . $supervisor->firma : '' }}" style="width: 50px;">
                </td>
            </tr>
            <tr>
                <td>Líder de la Actividad</td>
                <td>{{ $lider->nombre_completo }}</td>
                <td>{{ $lider->cargo }}</td>
                <td><img src="{{ $lider->firma ? env('APP_URL') . '/' . $lider->firma : '' }}" style="width: 50px;">
                </td>
            </tr>
            @foreach ($operarios as $operario)
                <tr>
                    <td>Operario</td>
                    <td>{{ $operario->nombre_completo }}</td>
                    <td>{{ $operario->cargo }}</td>
                    <td><img src="{{ $operario->firma ? env('APP_URL') . '/' . $operario->firma : '' }}"
                            style="width: 50px;"></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th style="background-color: #ddd; text-align: center; width: 40%">ACTIVIDADES A REALIZAR</th>
                <th style="background-color: #ddd; text-align: center; width: 60%">DETALLE</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $servicio->servicio->nombre }}</td>
                <td>{{ $servicio->servicio->descripcion }}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th style="text-align: center;">PELIGROS/ASPECTOS AMBIENTALES</th>
                <th colspan="5" style="text-align: center;">MEDIDAS DE CONTROL
                </th>
            </tr>
            <tr>
                <th></th>
                <th style="width: 150px;text-align: center;">eliminar</th>
                <th style="width: 150px;text-align: center;">sustituir</th>
                <th style="width: 150px;text-align: center;">ingenieria</th>
                <th style="width: 150px;text-align: center;">administrativos</th>
                <th style="width: 150px;text-align: center;">epp</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($orden->peligros as $peligro)
                @php
                    $peligros = $peligro->peligro->riesgos[0];
                    $eliminacion = $peligros->controlEliminacion->nombre ?? '';
                    $sustitucion = $peligros->controlSustitucion->nombre ?? '';
                    $ingenieria = $peligros->controlIngenieria->nombre ?? '';
                    $administrativo = $peligros->controlAdministrativo->nombre ?? '';
                    $epp = $peligros->controlEpp->nombre ?? '';
                @endphp
                <tr>
                    <td>{{ $peligro->peligro->nombre }}</td>
                    <td>{{ $eliminacion }}</td>
                    <td>{{ $sustitucion }}</td>
                    <td>{{ $ingenieria }}</td>
                    <td>{{ $administrativo }}</td>
                    <td>{{ $epp }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table>
        <tr>
            <td style="width: 22.3%">ACCION PREVENTIVA</td>
            <td style="width: 80%">{{ $orden->accion_preventiva }}</td>
        </tr>
        <tr>
            <td>RECOMENDACIONES DEL SUPERVISOR</td>
            <td>{{ $orden->recomendaciones_supervisor }}</td>
        </tr>
    </table>
</body>

</html>
