<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Boleta de Pago</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            height: 700px;
            margin: 0 auto;
            /* padding: 10px; */
            border: 1px solid #000;
        }

        .header img {
            height: 40px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .header .company-details p:nth-child(1) {
            font-size: 8px;
            text-align: center;
        }

        .header .company-details p:nth-child(2) {
            font-size: 12px;
            text-align: center;
            margin: 0px;
            font-weight: bold;
        }

        .header .boleta-details {
            position: absolute;
            top: 0;
            right: 0;
            padding-right: 30px;
        }

        .header .boleta-details p:nth-child(1) {
            font-size: 12px;
            color: purple;
            margin: 5px;
        }

        .header .boleta-details p:nth-child(2) {
            font-size: 8px;
            color: purple;
            margin: 0px;
            text-align: center;
        }

        .title-left {
            text-align: left;
            font-weight: bold;
            margin-top: 10px;
        }

        .title-right {
            text-align: right;
            font-weight: bold;
        }

        .details {
            width: 50%;
            margin: 10px 0;
            border-collapse: collapse;
        }

        .details th,
        .details td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }


        .totals {
            width: 100%;
            margin: 10px 0;
            border-collapse: collapse;
        }

        .totals th,
        .totals td {
            padding: 5px;
            text-align: left;
        }

        .totals .neto {
            font-weight: bold;
            font-size: 14px;
        }

        .signatures {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }

        .signatures .signature {
            text-align: center;
            /* border-top: 1px solid #000; */
            padding-top: 5px;
            width: 200px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header" style="margin-bottom: 10px">
            <div>
                <img src="{{ $logo }}">
            </div>
            <div class="company-details">
                <p><strong>SCORPION EMPRESA INDIVIDUAL DE RESPONSABILIDAD LIMITADA</strong></p>
                <p>RUC Nº 20489629551</p>
            </div>
            <div class="boleta-details">
                <p><strong>BOLETA DE PAGO</strong></p>
                <p>D.S. 001-08-TR</p>
            </div>
        </div>
        <div style="position: relative;">
            <h4 class="title-left" style="display: inline;">DATOS DEL TRABAJADOR:</h4>
            <h4 class="title-right" style="display: inline; position: absolute; right: 90px; margin-top: 0;">CODIGO:
            </h4>
            <h4 style="display: inline; position: absolute; right: 30px; margin-top: 0;">10</h4>
        </div>
        <div>
            <div>
                <!-- Datos del Trabajador -->
                <table class="details">
                    <tr>
                        <th style="font-weight: unset; font-size: 10px">APELLIDOS Y NOMBRES:</th>
                        <td style="font-weight: bold; font-size: 10px">CÓRDOVA SALVADOR YOMAR OLMER</td>
                    </tr>
                    <tr>
                        <th style="font-weight: unset; font-size: 10px">OCUPACIÓN:</th>
                        <td style="font-weight: bold; font-size: 10px">OPERARIO PTARD</td>
                    </tr>
                    <tr>
                        <th style="font-weight: unset; font-size: 10px">CATEGORÍA:</th>
                        <td style="font-weight: bold; font-size: 10px">OBRERO</td>
                    </tr>
                </table>
            </div>
            <div style="width: 420px;">
                <!-- Datos del Trabajador -->
                <table class="details" style="width: 100%;">
                    <tr>
                        <th style="font-weight: unset; font-size: 10px">MES</th>
                        <td style="font-weight: bold; font-size: 10px">Jun-24</td>
                        <th style="font-weight: unset; font-size: 10px; text-align: center;" colspan="3">DEL
                            01/06/2024 AL 30/06/2024</th>
                        <th style="font-weight: unset; font-size: 10px;background-color: #FFBF00;">TOTAL</th>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; font-size: 7px; background-color: #FFBF00;">DIAS LABORADOS</td>
                        <td style="font-weight: bold; font-size: 7px; background-color: #FFBF00;">DIAS LIBRES PAGADOS
                        </td>
                        <td style="font-weight: bold; font-size: 7px; background-color: #FFBF00;">FERIADOS</td>
                        <td style="font-weight: bold; font-size: 7px; background-color: #FFBF00;">DIAS NO LABORADAS
                            PERRMISOS Y/O SUSPENSION</td>
                        <td style="font-weight: bold; font-size: 7px; background-color: #FFBF00;">INASISTENCIAS</td>
                        <td style="font-weight: bold; font-size: 7px; background-color: #FFBF00;">DIAS</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; font-size: 10px">20</td>
                        <td style="font-weight: bold; font-size: 10px">7</td>
                        <td style="font-weight: bold; font-size: 10px">2</td>
                        <td style="font-weight: bold; font-size: 10px"></td>
                        <td style="font-weight: bold; font-size: 10px"></td>
                        <td style="font-weight: bold; font-size: 10px">29</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; font-size: 10px">BASICO:</td>
                        <td style="font-weight: bold; font-size: 10px" colspan="5">2,250.00</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="position: absolute; top: 48; right: 0; width: 200px">
            <!-- Datos del Trabajador -->
            <table class="details" style="width: 100%">
                <tr>
                    <th style="font-weight: unset; font-size: 10px">D.N.I. N°:</th>
                    <td style="font-weight: bold;">71725951</td>
                </tr>
                <tr>
                    <th style="font-weight: unset; font-size: 10px">S.N.P.-S.P.P.P:</th>
                    <td style="font-weight: bold;">ONP</td>
                </tr>
                <tr>
                    <th style="font-weight: unset; font-size: 10px">Nº DE ESSALIUD:</th>
                    <td style="font-weight: bold;"></td>
                </tr>
                <tr>
                    <th style="font-weight: unset; font-size: 10px">Nº DE CUPP</th>
                    <td style="font-weight: bold;">71725951</td>
                </tr>
                <tr>
                    <th style="font-weight: unset; font-size: 10px">F.INGRESO:</th>
                    <td style="font-weight: bold;">16/01/2023</td>
                </tr>
                <tr>
                    <th style="font-weight: unset; font-size: 10px">F. CESE:</th>
                    <td style="font-weight: bold;">-</td>
                </tr>
            </table>
        </div>

        <!-- Ingresos y Deducciones -->
        <table class="details" style="width: 100%;">
            <thead>
                <tr>
                    <th colspan="2" style="background-color: #FFBF00;">INGRESOS</th>
                    <th colspan="2" style="background-color: #FFBF00;">DEDUCCIONES</th>
                    <th colspan="2" style="background-color: #FFBF00;">APORTE EMPLEADOR</th>
                </tr>
            </thead>
            <thead>
                <tr>
                    <th style="font-size: 10px; background-color: #FFBF00;">CONCEPTO</th>
                    <th style="font-size: 10px; background-color: #FFBF00;">IMPORTE</th>
                    <th style="font-size: 10px; background-color: #FFBF00;">CONCEPTO</th>
                    <th style="font-size: 10px; background-color: #FFBF00;">IMPORTE</th>
                    <th style="font-size: 10px; background-color: #FFBF00;">CONCEPTO</th>
                    <th style="font-size: 10px; background-color: #FFBF00;">IMPORTE</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-size: 8px">REMUNERACIONES</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px">APORTE  OBLIGATORIO A LA AFP</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px">ESSALUD 9%</td>
                    <td style="font-size: 8px">231.98</td>
                </tr>
                <tr>
                    <td style="font-size: 8px">JORNAL BASICO</td>
                    <td style="font-size: 8px">2,175.00</td>
                    <td style="font-size: 8px">APORTE  OBLIGATORIO A LA ONP</td>
                    <td style="font-size: 8px">335.08</td>
                    <td style="font-size: 8px">S.C.T.R. SALUD</td>
                    <td style="font-size: 8px">64.44</td>
                </tr>
                <tr>
                    <td style="font-size: 8px">DOMINGOS</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px">SEGURO DE INVALIDEZ Y SOBR.</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px">S.C.T.R. PENSIONES</td>
                    <td style="font-size: 8px">128.88</td>
                </tr>
                <tr>
                    <td style="font-size: 8px">FERIADOS</td>
                    <td style="font-size: 8px">300.00</td>
                    <td style="font-size: 8px">FCJMMS-LEY 29741</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px">VIDA LEY</td>
                    <td style="font-size: 8px">38.66</td>
                </tr>
                <tr>
                    <td style="font-size: 8px">HORAS EXTRAS</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px">IMPUESTO A LA RENTA</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                </tr>
                <tr>
                    <td style="font-size: 8px">ASIGNACION FAMILIAR</td>
                    <td style="font-size: 8px">102.50</td>
                    <td style="font-size: 8px">SUSPENSIÓN</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                </tr>
                <tr>
                    <td style="font-size: 8px">LICENCIA CON GOCE</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px">DESCUENTO PEN. ALIMENTICIA 30%</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                </tr>
                <tr>
                    <td style="font-size: 8px">VACACIONES</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px">ADELANTOS</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                </tr>
                <tr>
                    <td style="font-size: 8px">LICENCIA POR MATERNIDAD</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                </tr>
                <tr>
                    <td style="font-size: 8px">MOVILIDAD</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                </tr>
                <tr>
                    <td style="font-size: 8px">DESCANSO MÉDICO SUBSIDIADO</td>
                    <td style="font-size: 8px">-</td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                    <td style="font-size: 8px"></td>
                </tr>
                <tr>
                    <td style="font-size: 10px; font-weight: bold;">TOTAL REMUNERACION S/</td>
                    <td style="font-size: 10px; font-weight: bold;">2,577.50</td>
                    <td style="font-size: 10px">TOTAL DEDUCCIONES S/.</td>
                    <td style="font-size: 10px; font-weight: bold;">335.08</td>
                    <td style="font-size: 10px">TOTAL APORTACIONES  S/.</td>
                    <td style="font-size: 10px; font-weight: bold;">463.96</td>
                </tr>
            </tbody>
        </table>
        <table class="details" style="width: 18%;">
            <tr>
                <td style="font-size: 10px; background-color: #FFBF00;">NETO A PAGAR S/.</td>
            </tr>
            <tr>
                <td style="font-weight: bold; text-align: center;"> 2,242.42</td>
            </tr>
        </table>

        <!-- Firmas -->
        <div class="signatures">
            <div class="signature" style="position: absolute; bottom: 330px; left: 150px;">
                <p style="margin: 0;">____________________________________</p>
                <p >EMPLEADOR</p>
            </div>
            <div class="signature" style="position: absolute; bottom: 330px; right: 20px;">
                <p style="margin: 0;">____________________________________</p>
                <p>TRABAJADOR</p>
            </div>
        </div>
    </div>
</body>

</html>
