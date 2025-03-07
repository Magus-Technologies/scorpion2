<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Pago</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 14px;
        }

        .container {
            max-width: 950px;
            margin: auto;
            padding: 2px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            border: 1px solid black;
            padding: 2px;
        }

        .header-1 .logo {
            width: 60px;
            height: 60px;
            border: 1px solid black;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 10px;
        }

        .header-2 h4,
        .header-2 h5 {
            margin: 4px 0;
            font-size: 14px;
        }

        .title {
            font-weight: bold;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .info {
            margin: 0;
            font-size: 10px;
        }

        .bold {
            font-weight: bold;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .table-sign {
            width: 100%;
            border-collapse: collapse;
            margin-top: 60px
        }

        .table th,
        .table td {
            border: 1px solid black;
            padding: 4px;
            font-size: 12px;
            text-align: left;
        }

        .header-dark {
            background-color: #333;
            color: #fff;
        }

        .neto {
            text-align: right;
            margin-top: 10px;
        }

        #signatures {
            display: inline-block;
            margin-top: 20px;

        }

        .signature {
            text-align: center;
        }

        .signature p {
            margin: 0;
            font-size: 12px;
        }
    </style>

</head>

<body>
    <div class="container">
        <div class="header">
            {{-- <div class="header-1">
                <div class="logo">
                    <img src="{{ asset('img/bg/bg1.png') }}" alt="Logo" class="logo">
                </div>
            </div> --}}
            <div class="header-2">
                <h4 class="title">BOLETA DE PAGO {{ $period }}</h4>
                <p class="info">D.S Nº 007-2009-TR LEY BASE 27735 - REGLAMENTO LEY Nº 29351 Y LEY PRORROGA 29714</p>
                <h5 class="bold">TUTO CONTABLE</h5>
                <h5>20566143990</h5>
            </div>
        </div>

        <table class="table">
            <thead style="display: table-row-group;">
                <tr>
                    <th colspan="2">Documento de Identidad</th>
                    <th>Nombre y Apellidos</th>
                    <th>Situación</th>
                </tr>
            </thead>
            <tbody style="display: table-row-group;">
                <tr>
                    <td>Tipo</td>
                    <td>Número</td>
                    <td rowspan="2">{{ $empleado->nombre_completo }}</td>
                    <td rowspan="2">{{ $empleado->status }}</td>
                </tr>
                <tr>
                    <td>DNI:</td>
                    <td>{{ $empleado->dni }}</td>
                </tr>
                <tr>
                    <th>Fecha de Ingreso</th>
                    <th>Tipo de Trabajador</th>
                    <th>Cargo</th>
                    <th>Regimen Laboral</th>
                </tr>
                <tr>
                    <td>{{ $empleado->fecha_ingreso }}</td>
                    <td>{{ $empleado->categoria }}</td>
                    <td>{{ $empleado->cargo }}</td>
                    <td>{{ $empleado->tipo_contrato }}</td>
                </tr>
            </tbody>
        </table>

        <table class="table">
            <thead>
                <tr>
                    <th>Período Computable</th>
                    <th>Total Meses</th>
                    <th>Total Faltas</th>
                    <th>Sistema de Pensiones</th>
                    <th>Seguro Social</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $empleado->fecha_ingreso }} al {{ $empleado->fecha_fin_contrato }}</td>
                    <td>{{ $meses ?? 0 }}</td>
                    <td>{{ $faltas ?? 0 }}</td>
                    <td>{{ $empleado->pensiones }}</td>
                    <td>{{ $empleado->atencion_salud }}</td>
                </tr>
            </tbody>
        </table>

        <table class="table">
            <thead>
                <tr class="header-dark">
                    <th>Conceptos</th>
                    <th>Ingresos S/.</th>
                    <th>Descuentos S/.</th>
                    <th colspan="2">Neto S/.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>JORNAL BASICO</td>
                    <td>{{ number_format(1500, 2, '.', ',') }}</td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>ASIGNACIÓN FAMILIAR</td>
                    <td>{{ number_format(100, 2, '.', ',') }} </td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>PROMEDIO HORAS EXTRAS</td>
                    <td>{{ $extra }}</td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>PROMEDIO BONIFICACIONES REGULARES</td>
                    <td>0.00</td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
                <tr class="bold">
                    <td colspan="1">TOTAL INGRESOS COMPUTABLES</td>
                    <td>{{ number_format($total, 2, '.', ',') }}</td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>GRATIF. F.PATRIAS NAVIDAD LEY 29351 Y 30334</td>
                    <td>{{ $grati }}</td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>BONIF. EXTRAORD. TEMPORAL LEY 29351 y 30334</td>
                    <td>0.00</td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
                <tr class="bold">
                    <td colspan="5">DESCUENTO</td>
                </tr>
                <tr class="bold">
                    <td colspan="5">APORTES TRABAJADOR</td>
                </tr>
                <tr>
                    <td>RENTA QUINTA CATEGORÍA RETENCIONES</td>
                    <td></td>
                    <td>0.00</td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>SISTEMA NAC. DE PENSIONES DL 19990</td>
                    <td></td>
                    <td>0.00</td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>PROMEDIO FALTAS</td>
                    <td></td>
                    <td>{{ number_format($total_faltas ?? 0, 2, '.', ',') }}</td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td>NETO A PAGAR</td>
                    <td colspan="2"></td>
                    <td colspan="2">{{ number_format($total_neto, 2, '.', ',') }}</td>

                </tr>
            </tbody>
        </table>

        <table class="table-sign">
            <tbody>
                <tr>
                    <td>
                        <div class="signature">
                            <p>_____________________________</p>
                            <p class="bold">Firma del Empleador</p>
                        </div>
                    </td>
                    <td>
                        <div class="signature">
                            <p>_____________________________</p>
                            <p class="bold">Firma del Trabajador</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
