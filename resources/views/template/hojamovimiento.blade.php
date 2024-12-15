<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoja de Movimiento de Personal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 5px;
        }
        .header {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }
        .small-header {
            text-align: right;
            color: red;
            font-weight: bold;
        }
        .signature {
            text-align: center;
            margin-top: 40px;
        }
        .bg-blue {
            background-color: #d9e1f2;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="4" class="header">
                <img src="{{ $logo }}" alt="Logo" style="width: 150px; float: left;">
                HOJA DE MOVIMIENTO DE PERSONAL
                <span class="small-header">No. {{str_pad($datos->id, 4, '0', STR_PAD_LEFT)}}</span>
            </td>
        </tr>
        <tr>
            <td><b>NOMBRES Y APELLIDOS:</b></td>
            <td class="bg-blue" colspan="3">{{$datos->colaborador}}</td>
        </tr>
        <tr>
            <td><b>CARGO:</b></td>
            <td class="bg-blue" colspan="3">{{$datos->cargo}}</td>
        </tr>
        <tr>
            <td><b>SEDE / PLANTA:</b></td>
            <td class="bg-blue" colspan="3">{{$datos->sede}}</td>
        </tr>
        <tr>
            <td><b>TIPO DE AUSENTISMO:</b></td>
            <td class="bg-blue" colspan="3">{{$datos->tipo}}</td>
        </tr>
        <tr>
            <td><b>DETALLE DEL AUSENTISMO:</b></td>
            <td class="bg-blue" colspan="3" style="height: 50px;">{{$datos->detalle ?? '-'}}</td>
        </tr>
        <tr>
            <td><b>FECHAS:</b></td>
            <td class="bg-blue"><b>INICIO:</b>{{$datos->fecha_inicio}}</td>
            <td class="bg-blue"><b>RETRONO:</b>{{$datos->fecha_termino}}</td>
            <td class="bg-blue"><b>DÍAS:</b>{{$datos->numero_dias}}</td>
        </tr>
        <tr>
            <td colspan="4" class="bg-blue" style="text-align: right;">
                {{$datos->sede}} - {{ date('d/m/Y') }}
            </td>
        </tr>
    </table>
    <br>
    <div class="signature">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; text-align: center;">
                    <div style="display: inline-block; border-top: 1px solid black; padding-top: 5px; width: auto;">
                        <b>COLABORADOR</b>
                    </div>
                </td>
                <td style="border: none; text-align: center;">
                    <div style="display: inline-block; border-top: 1px solid black; padding-top: 5px; width: auto;">
                        <b>JEFE INMEDIATO</b>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
