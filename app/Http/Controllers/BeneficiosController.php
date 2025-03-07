<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Usuario;
use App\Models\HrEmpleado;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\HrCostoLaboral;
use Carbon\Carbon;
use App\Models\Gratificaciones;
use ZipArchive;
use App\Models\TipoDocumento;
use App\Models\Asistencia;
use App\Models\Empleado;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BeneficiosController extends Controller
{
    public function index(Request $request)
    {
        $bancos = DB::table('empleados as he')
            ->join('hr_costo_laboral as hc', 'he.id', '=', 'hc.empleado_id')
            ->select('hc.banco_sueldo', DB::raw('SUM(hc.total_sueldos) as total'), DB::raw('COUNT(hc.banco_sueldo) as empleados'))
            ->groupBy('hc.banco_sueldo')
            ->get();

        return view('modules.asistencia.beneficios-sociales', compact('bancos'));
    }

    public function getEmpleados(Request $request)
    {
        // Validar y extraer el periodo (maneja errores si es nulo o incorrecto)
        $periodo = explode('-', $request->input('periodo', '0000-00'));
        if (count($periodo) < 2) {
            return response()->json(['error' => 'Periodo inválido'], 400);
        }

        [$anios, $mes] = $periodo;

        // Manejo de fechas con Carbon
        $primerDia = Carbon::create($anios, $mes, 1)->format('d/m/Y');
        $ultimoDia = Carbon::create($anios, $mes, 1)->endOfMonth()->format('d/m/Y');

        // Consulta optimizada con select()
        $empleados = Empleado::with(['costos', 'laborales'])
            ->get()
            ->map(function ($empleado) use ($primerDia, $ultimoDia) {
                return [
                    'id' => $empleado->id,
                    'dni' => $empleado->dni,
                    'nombre' => $empleado->nombre_completo,
                    'tipo_doc' => 'dni',
                    'cuspp' => $empleado->cuspp,
                    'inicio_contrato' => $empleado->fecha_ingreso,
                    'fin_contrato' => $empleado->fecha_fin_contrato,
                    'del' => $primerDia,
                    'al' => $ultimoDia
                ];
            });

        return response()->json($empleados);
    }

    public function generateZip(Request $request)
    {
        $zipFileName = "boletas_empleados.zip";
        $storagePath = storage_path($zipFileName);

        // Crear directorio temporal si no existe
        $tempDirectory = storage_path('app/temp');
        if (!File::exists($tempDirectory)) {
            File::makeDirectory($tempDirectory, 0777, true, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($storagePath, ZipArchive::CREATE) === TRUE) {
            $mes = $request->mes;
            $anio = $request->anio;
            $tipo_pago = $request->tipo_pago;

            $primero = Carbon::create($anio, $mes, 1)->format('Y-m-d');
            $ultimo = Carbon::create($anio, $mes, 1)->endOfMonth()->format('Y-m-d');

            $empleados = Empleado::where('status', 'ACTIVO')->get();

            $primerDia = Carbon::create($anio, $mes, 1)->format('d/m/Y');
            $ultimoDia = Carbon::create($anio, $mes, 1)->endOfMonth()->format('d/m/Y');

            foreach ($empleados as $empleado) {
                $costos = HrCostoLaboral::where('empleado_id', $empleado->id)->first();
                $meses = $costos->tiempo_contratado ?? 0;

                $faltas = Asistencia::where('empleado_id', $empleado->id)
                    ->whereBetween('fecha', [$primero, $ultimo])
                    ->where('tipo_asistencia', 'F')
                    ->count();

                $sumaHoras = Asistencia::where('empleado_id', $empleado->id)
                    ->whereBetween('fecha', [$primero, $ultimo])
                    ->selectRaw('tipo_asistencia, SUM(horas) as total_horas')
                    ->groupBy('tipo_asistencia')
                    ->get();

                $sueldoPorHora = 1500 / (8 * 30);
                $totalHorasExtras = $sumaHoras->where('tipo_asistencia', 'HE25')->first()->total_horas ?? 0;
                $hrsExtras = $totalHorasExtras * $sueldoPorHora * 1.25;
                $extra = number_format($hrsExtras, 2);

                $gratificacion = Gratificaciones::where('id_empleado', $empleado->id)
                    ->where('mes', intval($mes))
                    ->where('year', $anio)
                    ->first();

                $documento = TipoDocumento::where('code', 'DNI')->first();

                $total = array_sum([1500, 100, $extra]);
                $total_faltas = (1500 / 30) * $faltas;

                $grati = number_format($gratificacion->grati_patrias_navidad ?? 0, 2, '.', ',');
                $total_neto = array_sum([$total, $grati]) - $total_faltas;
                $period = "$primerDia - $ultimoDia";

                // Generar el PDF
                $pdf = Pdf::loadView(
                    'reportes.boletaEmpleado',
                    compact('empleado', 'costos', 'total', 'meses', 'grati', 'total_neto', 'period', 'documento', 'total_faltas', 'faltas', 'extra')
                )->setPaper('a4', 'landscape');

                $fname = strtolower(str_replace(' ', '_', $empleado->nombre)) . '.pdf';
                $pdfPath = $tempDirectory . '/' . $fname;

                File::put($pdfPath, $pdf->output());

                // Agregar el archivo PDF al ZIP
                $zip->addFile($pdfPath, $fname);
            }

            $zip->close();

            if (file_exists($storagePath)) {
                $response = response()->download($storagePath)->deleteFileAfterSend(true);

                // Eliminar archivos temporales
                foreach (glob($tempDirectory . '/*') as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }

                return $response;
            } else {
                return response()->json(['error' => 'El archivo ZIP no existe.'], 500);
            }
        } else {
            return response()->json(['error' => 'No se pudo crear el archivo ZIP'], 500);
        }
    }

    public function generateExcel(Request $request)
    {
        $mes = trim($request->mes);
        $anio = trim($request->anio);

        $empleados = Empleado::with(['costos', 'laborales'])
            ->orderBy('nombre_completo', 'asc')
            ->get();

        // Crear un nuevo Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Definir encabezados y anchos de columna

        $headers = [
            'DNI',
            'Apellidos y Nombres',
            'Cuspp',
            'Inicio Contrato',
            'Fin Contrato',
            'Cargo',
            'Seguro',
            'Tipo de Pago',
            'Correo',
            'Apf/Onp',
            'Banco',
            'Cuenta Sueldo',
            'Sueldo Basico',
            'Asign. Familar'
        ];
        $columnWidths = [14, 45, 20, 18, 18, 25, 18, 20, 20, 25, 15, 25, 18, 18];

        // Rellenar encabezados
        foreach ($headers as $index => $header) {
            $col = chr(65 + $index); // Convertir a letras A, B, C, ...
            $sheet->setCellValue($col . '1', $header);
            $sheet->getColumnDimension($col)->setWidth($columnWidths[$index]);
        }

        // Aplicar negrita a los encabezados
        $sheet->getStyle('A1:N1')->getFont()->setBold(true);

        // Llenar los datos de los clientes
        $row = 2;
        foreach ($empleados as $empleado) {
            $sheet->setCellValue('A' . $row, $empleado->dni);
            $sheet->setCellValue('B' . $row, $empleado->nombre_completo);
            $sheet->setCellValue('C' . $row, $empleado->cuspp);
            $sheet->setCellValue('D' . $row, $empleado->inicio_contrato);
            $sheet->setCellValue('E' . $row, $empleado->fin_contrato);
            $sheet->setCellValue('F' . $row, $empleado->cargo);
            $sheet->setCellValue('G' . $row, $empleado->seguros);
            $sheet->setCellValue('H' . $row, $empleado->tipo_pago);
            $sheet->setCellValue('I' . $row, $empleado->correo);
            $sheet->setCellValue('J' . $row, $empleado->pensiones);
            $sheet->setCellValue('K' . $row, $empleado->celular);
            $sheet->setCellValue('L' . $row, $empleado->celular);
            $sheet->setCellValue('M' . $row, 1500);
            $sheet->setCellValue('N' . $row, $empleado->asignacion_familiar);

            $sheet->getStyle("A{$row}:N{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $row++;
        }
        $sheet->getStyle('A1:N' . ($row - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);


        // Crear el escritor y guardar el archivo
        $writer = new Xlsx($spreadsheet);
        $fileName = "empleados_{$mes}_{$anio}.xlsx";
        $writer->save($fileName);

        // Descargar el archivo
        return response()->download($fileName)->deleteFileAfterSend(true);
    }

    public function generateTxt(Request $request)
    {
        $anio = $request->input('anio');
        $mes = str_pad($request->mes, 2, '0', STR_PAD_LEFT);


        $tipo_pago = $request->input('tipo_pago') ?? 'mensual';
        $empleados = Empleado::with(['costos', 'laborales'])
            ->orderBy('nombre_completo', 'asc')
            ->get();

        $data = "";
        $sp1 = str_repeat(' ', 6);
        $sp2 = str_repeat(' ', 7);
        $sp3 = str_repeat(' ', 7);
        $sp4 = str_repeat(' ', 7);
        $code = ['0' => '1', '1' => '3', '4' => '4'];

        foreach ($empleados as $empleado) {
            $cuenta_sueldo = str_replace(' ', '', subject: $empleado->celular);
            $nombre = str_pad($empleado->nombre_completo, 75, ' ', STR_PAD_RIGHT);
            $c = $code[0] ?? '1';

            $porcentaje = $tipo_pago == 'mensual' ? 100 : $empleado->porcentaje;
            $monto = 1500 * ($porcentaje / 100);
            $montoNeto = number_format($monto, 2, '.', '');
            $saldo = str_pad($montoNeto, 18, '0', STR_PAD_LEFT);

            $data .= "2A{$cuenta_sueldo}{$sp1}{$c}{$empleado->dni}{$sp2}{$nombre}Referencia Beneficiario {$empleado->dni}{$sp3}Ref Emp {$empleado->dni}{$sp4}0001{$saldo}\n";
        }

        $fileName = "HABERES_{$anio}{$mes}.txt";
        return response()->json([
            'fileName' => $fileName,
            'data' => $data
        ]);
    }

    public function generateBoleta(Request $request)
    {

        $id = $request->id;
        $mes = $request->mes;
        $anio = $request->anio;

        $primerDia = '01/' . str_pad($mes, 2, '0', STR_PAD_LEFT) . '/' . $anio;
        $fechaFormat = $anio . '-' . str_pad($mes, 2, '0', STR_PAD_LEFT) . '-01';
        $ultimoDia = date('t/m/Y', strtotime($fechaFormat));

        $primero = Carbon::create($anio, $mes, 1)->format('Y-m-d');
        $ultimo = Carbon::create($anio, $mes, 1)->endOfMonth()->format('Y-m-d');

        $empleado = Empleado::where('empleados.id', $id)->first();

        $documento = TipoDocumento::where('code', $empleado->tipo_doc)->first();
        $costos = HrCostoLaboral::where('empleado_id', $id)->first();
        $faltas = Asistencia::where('empleado_id', $id)
            ->whereBetween('fecha', [$primero, $ultimo])
            ->where('tipo_asistencia', 'F')
            ->count();

        $meses = $costos->tiempo_contratado ?? 0;

        $gratificacion = Gratificaciones::where('id_empleado', $id)
            ->where('mes', intval($mes))
            ->where('year', $anio)
            ->first();

        $sumaHoras = Asistencia::where('empleado_id', $request->id)
            ->whereBetween('fecha', [$primero, $ultimo])
            ->selectRaw('tipo_asistencia, SUM(horas) as total_horas')
            ->groupBy('tipo_asistencia')
            ->get();

        $sueldoPorHora = $costos->sueldo_basico / (8 * 30);
        $totalHorasExtras = $sumaHoras->where('tipo_asistencia', 'HE25')->first()->total_horas ?? 0;
        $hrsExtras = $totalHorasExtras * $sueldoPorHora * 1.25;
        $extra = number_format($hrsExtras, 2);

        $total = array_sum([$costos->sueldo_basico, $costos->asignacion_familiar, $gratificacion, $extra]);
        $total_faltas = ($costos->sueldo_basico / 30) * $faltas;

        $grati = $gratificacion->grati_patrias_navidad ?? 0;
        $total_neto = array_sum([$total, $grati]) - $total_faltas;
        $period = "$primerDia - $ultimoDia";


        $pdf = Pdf::loadView('reportes.boletaEmpleado', compact('empleado', 'costos', 'total', 'meses', 'grati', 'total_neto', 'period', 'documento', 'faltas', 'total_faltas', 'extra'))
            ->setPaper('a4', 'landscape');

        $fname = explode(" ", $empleado->nombre);
        $nombre_formateado = strtolower(implode("_", $fname));
        $formato = "boleta_" . ucwords($nombre_formateado) . "_$mes" . "_$anio" . ".pdf";
        return $pdf->stream($formato);
    }
}
