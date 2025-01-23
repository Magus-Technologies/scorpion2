<!DOCTYPE html>
<html>

<head>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        .header {
            font-weight: bold;
        }

        .highlight {
            font-weight: bold;
            color: red;
        }

        .total {
            font-weight: bold;
            font-size: 20px;
        }
    </style>
</head>

<body>
    <p>Señor(es) <strong>{{ strtoupper($empresa_compania) }}</strong>
        <br>
        Atención: <strong>{{ strtoupper($contacto) }}</strong>
    </p>
    <p>Por la presente le hacemos llegar nuestro saludos cordiales y agradecemos su preferencia por nuestros
        servicios; enseguida, ponemos a su disposición
        nuestra propuesta técnica y ecónomica para su consideración.
    </p>
    <h1>Propuesta Económica</h1>

    <table>
        <tr>
            <th class="header">Cotización Nro.</th>
            <td>{{ $cotizacion_numero }}</td>
            <th class="header">Empresa / Compañía</th>
            <td>{{ $empresa_compania }}</td>
        </tr>
        <tr>
            <th class="header">Contacto</th>
            <td>{{ $contacto }}</td>
            <th class="header">Planta / Instalación</th>
            <td>{{ $planta }}</td>
        </tr>
        <tr>
            <th class="header">Tipo de documento</th>
            <td><span class="header">{{ $tipo_documento }}</span></td>
            <th class="header">Condiciones de pago</th>
            <td><span class="header">{{ $condiciones_pago }}</span></td>
        </tr>
        <tr>
            <th class="header">Moneda</th>
            <td>{{ $moneda }}</td>
            <th class="header">Tipo de cambio</th>
            <td>{{ $tipo_cambio }}</td>
        </tr>
    </table>

    <h2>Servicios Cotizados</h2>
    <table>
        <tr>
            <th class="header">Servicio</th>
            <th class="header">Detalle</th>
            <th class="header">Costo</th>
        </tr>
        <!-- Loop para los servicios con estado 1 -->
        @foreach ($servicios as $servicio)
            @if ($servicio['estado'] == 1)
                <tr>
                    <td>{{ $servicio['nombre'] }}</td>
                    <td>{{ $servicio['descripcion'] }}</td>
                    <td>{{ $servicio['costo'] ?? 0.0 }}</td>
                </tr>
            @endif
        @endforeach
    </table>
    <br>
    <table>
        <tr>
            <th class="header">Sub total</th>
            <td>{{ $costo_unitario }}</td>
            <th class="header">IGV%</th>
            <td>{{ $igv }}</td>
        </tr>
        <tr>
            <th class="header">IGV</th>
            <td>{{ $costo_total - $costo_unitario }}</td>
            <th class="header">Costo total</th>
            <td>{{ $costo_total }}</td>
        </tr>
    </table>
    <p>Cordialmente,</p>

    <p><a href="{{ $pdf_link }}">Descargar propuesta técnica y económica (PDF)</a></p>
</body>

</html>
