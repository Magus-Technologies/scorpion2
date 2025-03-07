<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\HrEmpleado;
use App\Models\Meses;
use App\Models\Tareo;
use App\Models\TipoAsistencia;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TareoController extends Controller
{
    public function index()
    {
        $meses = Meses::all();
        $currentYear = date('Y');
        $mesActual = (int) date('m');
        $years = range($currentYear, $currentYear - 5);
        $tiposAsistencia = TipoAsistencia::all();
        return view('modules.tareo', compact('meses', 'years', 'mesActual', 'tiposAsistencia'));
    }

    public function getAll(Request $request)
    {
        $mes = $request->input('mes');
        $anios = $request->input('anios');
        $primerDia = '01/' . str_pad($mes, 2, '0', STR_PAD_LEFT) . '/' . $anios;
        $fechaFormat = $anios . '-' . str_pad($mes, 2, '0', STR_PAD_LEFT) . '-01';
        $ultimoDia = date('t/m/Y', strtotime($fechaFormat));
        $query = Empleado::all();

        $empleados = $query->map(function ($empleado) use ($primerDia, $ultimoDia, $mes, $anios) {
            return [
                'id' => $empleado->id,
                'dni' => $empleado->dni,
                'nombre_completo' => $empleado->nombre_completo,
                'empresa' => $empleado->empresa,
                'sede' => $empleado->sede,
                'cargo' => $empleado->cargo,
                'status' => $empleado->status,
                'del' => $primerDia,
                'al' => $ultimoDia,
                'mes' => $mes,
                'ano' => $anios,
            ];
        });
        return response()->json($empleados);
    }

    public function save(Request $request)
    {
        // Valida los datos recibidos
        $validated = $request->validate([
            'id' => 'required|string',
            'value' => 'nullable',
        ]);

        // Busca el campo en la tabla tareo basado en el ID
        $field = $validated['id'];
        $value = $validated['value'];

        $fecha = explode('/', $request->fecha);
        $tareo = Tareo::where('mes', $fecha[1])
            ->where('year', $fecha[2])
            ->where('id_empleado', $request->idEmpleado)
            ->first();

        if ($tareo) {
            $tareo->$field = $value;
            $tareo->save();
        } else {
            $tareo = new Tareo();
            $tareo->$field = $value;
            $tareo->id_empleado = $request->idEmpleado;
            $tareo->mes = $fecha[1];
            $tareo->year = $fecha[2];
            $tareo->save();
        }
        return response()->json(['success' => true]);
    }

    public function expotarTareo(Request $request)
    {
        $mes = $request->mes;
        $anio = $request->anio;
        $primero = Carbon::create($anio, intval($mes), 1)->format('Y-m-d');
        $ultimo = Carbon::create($anio, intval($mes), 1)->endOfMonth()->format('Y-m-d');

        $empleados = Empleado::orderBy('nombre_completo', 'asc')->get();
        $tipoAsis = TipoAsistencia::pluck('nombre')->toArray();
        $abrevs = TipoAsistencia::pluck('abreviatura')->toArray();

        // Crear un nuevo Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Cambia el título de la hoja
        $sheet->setTitle("TAREO {$primero} {$ultimo}");

        $headers = ['DNI', 'Apellidos y Nombres', 'Celular'];
        $fullHeaders = array_merge($headers, $tipoAsis);
        $columnWidths = array_fill(0, count($fullHeaders), 20);

        // Primera y última columna en formato Excel
        $i = $this->getExcelColumn(0);
        $f = $this->getExcelColumn(count($fullHeaders) - 1);

        // Rellenar encabezados
        foreach ($fullHeaders as $index => $header) {
            $col = $this->getExcelColumn($index); // Convierte el índice en una columna válida de Excel
            $sheet->setCellValue($col . '1', $header);
            $sheet->getColumnDimension($col)->setWidth($columnWidths[$index]);
        }

        // Aplicar negrita a los encabezados
        $sheet->getStyle("{$i}1:{$f}1")->getFont()->setBold(true);

        $row = 2;
        foreach ($empleados as $empleado) {
            $conteos = Asistencia::where('empleado_id', $empleado->id)
                ->whereBetween('fecha', [$primero, $ultimo])
                ->selectRaw('tipo_asistencia, COUNT(*) as total')
                ->groupBy('tipo_asistencia')
                ->get();

            $sheet->setCellValue('A' . $row, $empleado->dni);
            $sheet->setCellValue('B' . $row, $empleado->nombre_completo);
            $sheet->setCellValue('C' . $row, $empleado->celular);

            foreach ($abrevs as $index => $tipo) {
                $total = $conteos->where('tipo_asistencia', $tipo)->first();
                $totalCount = $total ? $total->total : '-';
                $col = $this->getExcelColumn(3 + $index); // Asegura que la columna es válida
                $sheet->setCellValue($col . $row, $totalCount);
            }

            // Alinear celdas a la izquierda
            $sheet->getStyle("{$i}{$row}:{$f}{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $row++;
        }

        // Aplicar bordes a la tabla
        $sheet->getStyle("{$i}1:{$f}" . ($row - 1))->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Crear el escritor y guardar el archivo
        $fileName = "Tareo_{$mes}_{$anio}.xlsx";
        $writer = new Xlsx($spreadsheet);
        $writer->save($fileName);

        return response()->download($fileName)->deleteFileAfterSend(true);
    }

    function getExcelColumn($index)
    {
        $column = '';
        while ($index >= 0) {
            $column = chr(($index % 26) + 65) . $column;
            $index = floor($index / 26) - 1;
        }
        return $column;
    }
}
