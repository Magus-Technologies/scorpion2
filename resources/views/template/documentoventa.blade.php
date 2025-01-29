<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura Electrónica</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            padding: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 10px;
        }

        .header img {
            height: 40px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .header .details {
            text-align: right;
        }

        .header .details h1 {
            font-size: 14px;
            margin: 0;
        }

        .section {
            /* margin: 20px 0; */
        }

        .section h2 {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .info-table,
        .items-table,
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .info-table td,
        .items-table th,
        .items-table td,
        .summary-table th,
        .summary-table td {
            border: 1px solid #000;
            padding: 5px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            border: none;
            /* Quitar las líneas */
            padding: 5px;
            /* Espaciado entre el contenido */
        }

        .info-table td:first-child {
            font-weight: bold;
            /* Resaltar los títulos */
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table td {
            border: none;
            /* Quitar las líneas */
            padding: 5px;
            /* Espaciado entre el contenido */
        }

        .items-table td:first-child {
            font-weight: bold;
            /* Resaltar los títulos */
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
            text-align: center;
        }

        .footer .section {
            text-align: left;
            margin-top: 5px;
        }

        .footer .section h3 {
            font-size: 10px;
            margin-bottom: 2px;
        }

        .footer .section p {
            margin: 0;
        }

        .bg-gray {
            background-color: #F4F4F4;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div>
                <img src="{{ $logo }}">
                <div style="position: absolute;top: 40;left: 0;">
                    <span style="font-size: 12px;">
                        CAL. NAZARENAS NRO. 13 P.J. COLUMNA PASCO <br>
                        PASCO - PASCO - YANACANCHA<br>
                        Cel.: 954455962 - 963647137<br>
                        Correo : administracion@scorpion.pe<br>
                        Web : www.scorpion.pe</span>
                </div>
            </div>
            <div
                style="position: absolute;top: 0;right: 0;padding: 5px; text-align: center; width: 200px; border: 2px solid black; border-radius: 10px;">
                <p>RUC: 20489629551</p>
                <h1>{{ $propuesta->tipo_doc }} ELECTRÓNICA</h1>
                <p>NRO: {{ $documento->serie }}-{{ agregarCerosIzquierda($documento->numero) }}</p>
            </div>
        </div>

        <!-- Información General -->
        <div class="section" style="margin-top: 120px;">
            <div style="width: 100%; text-align: center; padding: 1px; background-color: #EBEEF1">
                <h2>INFORMACIÓN GENERAL</h2>
            </div>
            <table class="info-table">
                <tr>
                    <td>Señor(es):</td>
                    <td>{{ $empresa->razon_social }}</td>
                    <td>Moneda:</td>
                    <td>{{ $propuesta->moneda }}</td>
                </tr>
                <tr>
                    <td>RUC:</td>
                    <td>{{ $empresa->ruc }}</td>
                    <td>Condición de Pago:</td>
                    <td>{{ $propuesta->condicion_pago }}</td>
                </tr>
                <tr>
                    <td>Dirección:</td>
                    <td>{{ $empresa->direccion }}</td>

                </tr>
                <tr>
                    <td>Fecha de Vencimiento:</td>
                    <td>07/02/2025</td>
                    <td>Fecha de Emisión:</td>
                    <td>17/01/2025</td>
                </tr>
            </table>
        </div>

        <!-- Detalle de Productos -->
        <div class="section">
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="background-color: #EBEEF1; border: none;">CÓDIGO</th>
                        <th style="background-color: #EBEEF1; border: none;">CANT.</th>
                        <th style="background-color: #EBEEF1; border: none;">UNIDAD</th>
                        <th style="background-color: #EBEEF1; border: none;">DESCRIPCIÓN</th>
                        <th style="background-color: #EBEEF1; border: none;">PRECIO</th>
                        <th style="background-color: #EBEEF1; border: none;">IMPORTE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($servicios as $i => $servicio)
                        <tr class="{{ $i % 2 !== 0 ? 'bg-gray' : '' }}">
                            <td>{{ $servicio->id_servicio }}</td>
                            <td>1</td>
                            <td>001</td>
                            <td>{{ $servicio->nombre }}</td>
                            <td class="text-right">{{ $servicio->costo }}</td>
                            <td class="text-right">{{ $servicio->costo }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Resumen -->
        <div class="section">
            <table class="summary-table">
                <thead>
                    <tr>
                        <th style="border: none; border-top: 1px solid black;">Sub Total:</th>
                        <th style="border: none; border-top: 1px solid black;">Dto. Total:</th>
                        <th style="border: none; border-top: 1px solid black;">Op. Exonerada:</th>
                        <th style="border: none; border-top: 1px solid black;">Op. Inafecta:</th>
                        <th style="border: none; border-top: 1px solid black;">Op. Gravada:</th>
                        <th style="border: none; border-top: 1px solid black;">Op. Gratuita:</th>
                        <th style="border: none; border-top: 1px solid black;">ISC:</th>
                        <th style="border: none; border-top: 1px solid black;">IGV (18%):</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border: none; border-bottom: 1px solid black;">{{ $propuesta->costo_unitario }}</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">{{ $propuesta->costo_unitario }}</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">
                            {{ $propuesta->costo_unitario * 0.18 }}</td>
                    </tr>
                    <tr>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"><span
                                style="font-weight: bold; font-size: 12px;">TOTAL:S/{{ $propuesta->costo_total }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="border: none; border-bottom: 1px solid black;"> SON :
                            {{ numeroALetras($propuesta->costo_total) }} Soles.</td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;">NRO. DE ITEMS :
                            {{ count($servicios) }}</td>
                    </tr>
                </tbody>
            </table>
            <table class="summary-table" style="margin-top: -1px;">
                <tbody>
                    <tr>
                        <td style="border: none;">INFORMACIÓN DEL CREDITO</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;">MONTO NETO PENDIENTE DE PAGO: S/ 3589.17</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;">TOTAL DE CUOTAS: 1.0</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none; background-color: #EBEEF1;">NRO. CUOTA FECHA DE VENCIMIENTO MONTO</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none; border-bottom: 1px solid black;">CUOTA 1 07/02/2025 3589.17</td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section">

            <table class="summary-table" style="margin-top: -1px;">
                <tbody>
                    <tr>
                        <td style="border: none;">CUENTAS BANCARIAS</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;">CUENTAS DE DETRACCION</td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;"><b>BCP DOLARES</b></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"><b>CUENTA DE DETRACCION - SCORPION EIRL</b></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;">CTA. CTE.: 280-9901742-1-86</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;">CTA. CTE.: 00-501-030201 - Banco-Nacion</td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;"><b>BCP SOLES</b></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"><b>BIEN O SERVICIO: 037 Demás servicios gravados con el IGV</b></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;">CTA. CTE.: 280-1900279-0-18</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"><b>COMPROBANTE SUJETA A DETRACCIÓN 12.0%</b></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;"><b>CCI BCP DOLARES</b></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"><b>Importe Referencial: S/. 251.09</b></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;">CTA. CTE.: 00228000990174218660</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;"><b>CCI BCP SOLES</b></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;">CTA. CTE.: 00228000190027901866</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;"><b>CTA BCP SOLES</b></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                    <tr>
                        <td style="border: none;">CTA. CTE.:</td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                        <td style="border: none;"></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>
