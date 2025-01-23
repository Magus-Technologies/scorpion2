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
                <h1>FACTURA ELECTRÓNICA</h1>
                <p>NRO: F001-00001394</p>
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
                    <td>EMPRESA DE MULTISERVICIOS HERMANOS LIVIA SALVADOR SOCIEDAD ANÓNIMA CERRADA</td>
                    <td>Moneda:</td>
                    <td>SOLES</td>
                </tr>
                <tr>
                    <td>RUC:</td>
                    <td>20608857450</td>
                    <td>Condición de Pago:</td>
                    <td>CRÉDITO A 21 DÍAS</td>
                </tr>
                <tr>
                    <td>Dirección:</td>
                    <td>OTR. CARRETERA CENTRAL NRO. 0 CAS. ANTACALLANCA HUANUCO-LAURICOCHA-SAN MIGUEL DE CAURI</td>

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
                    <tr>
                        <td>003</td>
                        <td>1.3548</td>
                        <td>001</td>
                        <td>ALQUILER DE BAÑOS QUÍMICOS DEL 26/01/2024 AL 25/11/2024</td>
                        <td class="text-right">300.00</td>
                        <td class="text-right">406.44</td>
                    </tr>
                    <tr class="bg-gray">
                        <td>003</td>
                        <td>6</td>
                        <td>001</td>
                        <td>MANTENIMIENTO DE BAÑOS QUÍMICOS DEL 26/01/2024 AL 25/11/2024</td>
                        <td class="text-right">175.00</td>
                        <td class="text-right">1,050.00</td>
                    </tr>
                    <tr>
                        <td>003</td>
                        <td>2</td>
                        <td>001</td>
                        <td>SERVICIO DE MOVILIZACIÓN Y DESMOVILIZACIÓN</td>
                        <td class="text-right">1000.00</td>
                        <td class="text-right">2,000.00</td>
                    </tr>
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
                        <td style="border: none; border-bottom: 1px solid black;">3,456.44</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">3,456.44</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">0.00</td>
                        <td style="border: none; border-bottom: 1px solid black;">622.16</td>
                    </tr>
                    <tr>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"><span style="font-weight: bold; font-size: 12px;">TOTAL:S/4,078.60</span></td>
                    </tr>
                    <tr>
                        <td style="border: none; border-bottom: 1px solid black;"> SON : CUATRO MIL SETENTA Y OCHO CON 60/100 Soles.</td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;"></td>
                        <td style="border: none; border-bottom: 1px solid black;">NRO. DE ITEMS : 3</td>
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
                        <td style="border: none;">CUOTA 1 07/02/2025 3589.17</td>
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

        

        <!-- Footer -->
        <div class="footer">
            <div class="section">
                <h3>Información del Crédito</h3>
                <p>MONTO NETO PENDIENTE DE PAGO: S/ 3,589.17</p>
                <p>TOTAL DE CUOTAS: 1.0</p>
                <p>CUOTA 1: S/ 3,589.17 - Vencimiento: 07/02/2025</p>
            </div>
        </div>
    </div>
</body>

</html>
