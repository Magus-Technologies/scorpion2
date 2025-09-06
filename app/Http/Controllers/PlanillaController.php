<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\HrCostoLaboral;
use App\Models\HrEmpleadoLaboral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class PlanillaController extends Controller
{
    public function empleados()
    {
        return view('modules.planilla.empleados');
    }

    public function boletas()
    {
        return view('modules.planilla.boletas');
    }
     public function comisiones()
    {
        return view('modules.planilla.comisiones');
    }

    public function getEmpleadosData(Request $request)
    {
        // Obtener mes y año actual o del request
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        
        // Crear fechas de inicio y fin del mes
        $fechaInicio = Carbon::create($ano, $mes, 1)->startOfMonth();
        $fechaFin = Carbon::create($ano, $mes, 1)->endOfMonth();
        
        // Consulta principal con joins y subconsultas para asistencias
        $empleados = Empleado::select([
                'empleados.id',
                'empleados.nombre_completo',
                'empleados.dni',
                'empleados.categoria',
                'empleados.cargo',
                'empleados.fecha_ingreso',
                'empleados.fecha_fin_contrato',
                'hr_costo_laboral.sueldo_basico',
                // Subconsultas para contar asistencias
                // Días trabajados (Entrada 'E')
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'E') as dias_laborados"),
                         
                // Feriados (no se descuentan)
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'FE') as feriados"),
                         
                // Vacaciones
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'V') as vacaciones"),
                         
                // Descanso médico
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'DM') as descanso_medico"),

                // Ausentismos (usando la tabla tipo_asistencia)
                DB::raw("(SELECT COUNT(*) FROM asistencias a 
                         INNER JOIN tipo_asistencia ta ON a.tipo_asistencia = ta.abreviatura 
                         WHERE a.empleado_id = empleados.id 
                         AND a.fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND ta.es_ausentismo = 1) as ausentismos"),
                         
                // Campos calculados
                DB::raw("ROUND(COALESCE(hr_costo_laboral.sueldo_basico, 0) / 30, 2) as jornal"),
                DB::raw("'" . $fechaInicio->format('d/m/Y') . " AL " . $fechaFin->format('d/m/Y') . "' as tarea_semana"),
                DB::raw("'" . $fechaInicio->locale('es')->format('M-y') . "' as periodo_mensual")
            ])
            ->leftJoin('hr_costo_laboral', 'empleados.id', '=', 'hr_costo_laboral.empleado_id')
            ->where('empleados.status', 'ACTIVO')
            ->orderBy('empleados.nombre_completo')
            ->get();

        // Procesar datos para DataTables
        $data = [];
        foreach ($empleados as $index => $empleado) {
            // Total días incluye: días laborados + feriados (feriados no se descuentan)
            $totalDiasTrabajados = $empleado->dias_laborados + $empleado->feriados;
            
            $data[] = [
                'numero' => $index + 1,
                'nombre_completo' => $empleado->nombre_completo,
                'dni' => $empleado->dni,
                'categoria' => strtoupper($empleado->categoria ?? 'EMPLEADO'),
                'cargo' => strtoupper($empleado->cargo ?? ''),
                'fecha_ingreso' => $empleado->fecha_ingreso ? Carbon::parse($empleado->fecha_ingreso)->format('d/m/Y') : '',
                'periodo_mensual' => $empleado->periodo_mensual,
                'tarea_semana' => $empleado->tarea_semana,
                'fecha_cese' => $empleado->fecha_fin_contrato ? Carbon::parse($empleado->fecha_fin_contrato)->format('d/m/Y') : '-',
                'jornal' => number_format($empleado->jornal, 2),
                'dias_laborados' => $empleado->dias_laborados,
                'feriados' => $empleado->feriados,
                'vacaciones' => $empleado->vacaciones,
                'descanso_medico' => $empleado->descanso_medico,
                'ausentismos' => $empleado->ausentismos ?? 0,
                'horas_extras' => 0, // TODO: Implementar cálculo de horas extras
                'total_dias_trabajados' => $totalDiasTrabajados,
                'descanso_medico_2' => $empleado->descanso_medico, // Repetido según Excel
                'horas_extras_2' => 0, // TODO: Implementar
                'total_dias_2' => $totalDiasTrabajados, // Repetido según Excel
                'basico' => number_format($empleado->sueldo_basico ?? 0, 2)
            ];
        }

        return response()->json([
            'data' => $data,
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data)
        ]);
    }

    public function exportarEmpleados(Request $request)
    {
        $mes = $request->mes;
        $ano = $request->ano;
        
        // Crear fechas de inicio y fin del mes
        $fechaInicio = Carbon::create($ano, $mes, 1)->startOfMonth();
        $fechaFin = Carbon::create($ano, $mes, 1)->endOfMonth();

        // Obtener datos de empleados usando la misma lógica que getEmpleadosData
        $empleados = Empleado::select([
                'empleados.id',
                'empleados.nombre_completo',
                'empleados.dni',
                'empleados.categoria',
                'empleados.cargo',
                'empleados.fecha_ingreso',
                'empleados.fecha_fin_contrato',
                'hr_costo_laboral.sueldo_basico',
                // Días trabajados (Entrada 'E')
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'E') as dias_laborados"),
                         
                // Feriados (no se descuentan)
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'FE') as feriados"),
                         
                // Vacaciones
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'V') as vacaciones"),
                         
                // Descanso médico
                DB::raw("(SELECT COUNT(*) FROM asistencias WHERE empleado_id = empleados.id 
                         AND fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND tipo_asistencia = 'DM') as descanso_medico"),

                // Ausentismos (usando la tabla tipo_asistencia)
                DB::raw("(SELECT COUNT(*) FROM asistencias a 
                         INNER JOIN tipo_asistencia ta ON a.tipo_asistencia = ta.abreviatura 
                         WHERE a.empleado_id = empleados.id 
                         AND a.fecha BETWEEN '{$fechaInicio}' AND '{$fechaFin}' 
                         AND ta.es_ausentismo = 1) as ausentismos"),
                DB::raw("ROUND(COALESCE(hr_costo_laboral.sueldo_basico, 0) / 30, 2) as jornal"),
            ])
            ->leftJoin('hr_costo_laboral', 'empleados.id', '=', 'hr_costo_laboral.empleado_id')
            ->where('empleados.status', 'ACTIVO')
            ->orderBy('empleados.nombre_completo')
            ->get();

        // Crear un nuevo Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Cambia el título de la hoja
        $sheet->setTitle("PLANILLA_EMPLEADOS_{$mes}_{$ano}");

        // Ajustar altura de las primeras filas para dar espacio al logo
        $sheet->getRowDimension('1')->setRowHeight(30);
        $sheet->getRowDimension('2')->setRowHeight(30);
        $sheet->getRowDimension('3')->setRowHeight(20);

        // Agregar logo SCORPION
        $logoPath = public_path('images/scorpion.png');
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('Logo Scorpion');
            $drawing->setPath($logoPath);
            $drawing->setHeight(60);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }

        // Agregar título "DATOS DE LOS TRABAJADORES" centrado
        $sheet->mergeCells('A3:R3');
        $sheet->setCellValue('A3', 'DATOS DE LOS TRABAJADORES');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A3')->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THICK);

        // Configurar ancho de columnas
        $columnWidths = [4, 25, 12, 12, 18, 12, 15, 20, 12, 10, 10, 8, 8, 10, 10, 10, 8, 12];
        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R'];
        
        foreach ($columns as $index => $col) {
            $sheet->getColumnDimension($col)->setWidth($columnWidths[$index]);
        }

        // Crear encabezados de doble fila como en la imagen
        $headerRow1 = 5; // Primera fila de encabezados
        $headerRow2 = 6; // Segunda fila de encabezados

        // Hacer las filas de encabezados más altas
        $sheet->getRowDimension($headerRow1)->setRowHeight(25);
        $sheet->getRowDimension($headerRow2)->setRowHeight(25);

        // Encabezados que ocupan ambas filas (rowspan) según imagen de ejemplo
        $singleHeaders = [
            'A' => 'N°',
            'B' => 'APELLIDOS Y NOMBRES',
            'C' => 'DNI',
            'D' => 'Categoria',
            'E' => "CARGO U\nOCUPACION",
            'F' => "FECHA DE\nINGRESO",
            'G' => "PERIODO\nMENSUAL",
            'H' => "TAREA POR\nSEMANA",
            'I' => "FECHA DE\nCESE",
            'J' => 'JORNAL'
        ];

        foreach ($singleHeaders as $col => $header) {
            $sheet->mergeCells($col . $headerRow1 . ':' . $col . $headerRow2);
            $sheet->setCellValue($col . $headerRow1, $header);
            $sheet->getStyle($col . $headerRow1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($col . $headerRow1)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($col . $headerRow1)->getAlignment()->setWrapText(true);
        }

        // Encabezados individuales como en la imagen (sin agrupación de "DÍAS LIBRES PAGADOS")
        $sheet->mergeCells('K5:K6');
        $sheet->setCellValue('K5', "DÍAS\nLABORA\nDOS");
        $sheet->getStyle('K5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('K5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('K5')->getAlignment()->setWrapText(true);

        $sheet->mergeCells('L5:L6');
        $sheet->setCellValue('L5', "DÍAS\nLIBRES\nPAGADO\nS");
        $sheet->getStyle('L5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('L5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('L5')->getAlignment()->setWrapText(true);

        $sheet->mergeCells('M5:M6');
        $sheet->setCellValue('M5', "FERIAD\nOS");
        $sheet->getStyle('M5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('M5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('M5')->getAlignment()->setWrapText(true);

        $sheet->mergeCells('N5:N6');
        $sheet->setCellValue('N5', "VACACIO\nNES");
        $sheet->getStyle('N5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('N5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('N5')->getAlignment()->setWrapText(true);

        // Encabezados individuales restantes según imagen de ejemplo
        $sheet->mergeCells('O5:O6');
        $sheet->setCellValue('O5', "DESCANSO\nMÉDICO");
        $sheet->getStyle('O5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('O5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('O5')->getAlignment()->setWrapText(true);

        $sheet->mergeCells('P5:P6');
        $sheet->setCellValue('P5', "TIEMPO\nDE\nHORAS\nEXTRAS");
        $sheet->getStyle('P5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('P5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('P5')->getAlignment()->setWrapText(true);

        $sheet->mergeCells('Q5:Q6');
        $sheet->setCellValue('Q5', "TOTAL\nDE\nDÍAS\nTRABAJADOS");
        $sheet->getStyle('Q5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('Q5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('Q5')->getAlignment()->setWrapText(true);

        $sheet->mergeCells('R5:R6');
        $sheet->setCellValue('R5', 'BÁSICO');
        $sheet->getStyle('R5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('R5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('R5')->getAlignment()->setWrapText(true);

        // Aplicar estilos a todos los encabezados (azul oscuro con texto amarillo)
        $sheet->getStyle("A5:R6")
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF040E6B'); // Azul más oscuro

        $sheet->getStyle("A5:R6")
            ->getFont()
            ->setBold(true)
            ->getColor()->setARGB('FFFFFF00'); // Texto amarillo

        $sheet->getStyle("A5:R6")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("A5:R6")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Llenar datos a partir de la fila 7
        $row = 7;
        foreach ($empleados as $index => $empleado) {
            // Total días incluye: días laborados + feriados (feriados no se descuentan)
            $totalDiasTrabajados = $empleado->dias_laborados + $empleado->feriados;
            
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, strtoupper($empleado->nombre_completo));
            $sheet->setCellValue('C' . $row, $empleado->dni);
            $sheet->setCellValue('D' . $row, strtoupper($empleado->categoria ?? 'EMPLEADO'));
            $sheet->setCellValue('E' . $row, strtoupper($empleado->cargo ?? ''));
            $sheet->setCellValue('F' . $row, $empleado->fecha_ingreso ? Carbon::parse($empleado->fecha_ingreso)->format('d/m/Y') : '');
            $sheet->setCellValue('G' . $row, $fechaInicio->locale('es')->format('M-y'));
            $sheet->setCellValue('H' . $row, "DEL " . $fechaInicio->format('d/m/Y') . " AL " . $fechaFin->format('d/m/Y'));
            $sheet->setCellValue('I' . $row, $empleado->fecha_fin_contrato ? Carbon::parse($empleado->fecha_fin_contrato)->format('d/m/Y') : '-');
            $sheet->setCellValue('J' . $row, number_format($empleado->jornal, 2));
            // Columnas bajo "DÍAS LIBRES PAGADOS"
            $sheet->setCellValue('K' . $row, $empleado->dias_laborados);
            $sheet->setCellValue('L' . $row, $empleado->feriados);
            $sheet->setCellValue('M' . $row, $empleado->vacaciones);
            $sheet->setCellValue('N' . $row, ($empleado->ausentismos ?? 0)); // Total ausentismos
            // Columnas individuales
            $sheet->setCellValue('O' . $row, $empleado->descanso_medico);
            $sheet->setCellValue('P' . $row, 0); // Horas extras - TODO: implementar
            $sheet->setCellValue('Q' . $row, $totalDiasTrabajados);
            $sheet->setCellValue('R' . $row, number_format($empleado->sueldo_basico ?? 0, 2));

            // Aplicar bordes a cada fila
            $sheet->getStyle("A{$row}:R{$row}")
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            // Centrar números
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("J{$row}:R{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            $row++;
        }

        // Crear el escritor y guardar el archivo
        $fileName = "Planilla_Empleados_{$mes}_{$ano}.xlsx";
        $writer = new Xlsx($spreadsheet);
        $writer->save($fileName);

        return response()->download($fileName)->deleteFileAfterSend(true);
    }

    private function getExcelColumn($index)
    {
        $column = '';
        while ($index >= 0) {
            $column = chr(($index % 26) + 65) . $column;
            $index = floor($index / 26) - 1;
        }
        return $column;
    }
      public function getEmployeeContributionsTemplates(Request $request)
    {
        $año = $request->get('año', date('Y'));
        $mes = $request->get('mes', date('m'));
        
        $templates = DB::table('plantillas_aportes_trabajador as pat')
            ->join('pension as p', 'pat.afp_id', '=', 'p.id')
            ->where('pat.anio', $año)
            ->where('pat.mes', $mes)
            ->where('pat.activo', 1)
            ->select([
                'pat.id',
                'pat.anio',
                'pat.mes', 
                'pat.afp_id',
                'p.nombre as afp_nombre',
                'pat.comision_flujo',
                'pat.comision_mixta',
                'pat.seguro_vida',
                'pat.tipo_fondo',
                'pat.maximo_asegurado',
                DB::raw('(pat.comision_flujo + pat.comision_mixta + pat.seguro_vida) as total_comision')
            ])
            ->get();

        return response()->json($templates);
    }

    // AGREGAR después de getEmployeeContributionsTemplates
    public function showEmployeeContributionTemplate($id)
    {
        $template = DB::table('plantillas_aportes_trabajador as pat')
            ->join('pension as p', 'pat.afp_id', '=', 'p.id')
            ->where('pat.id', $id)
            ->where('pat.activo', 1)
            ->select([
                'pat.id',
                'pat.anio',
                'pat.mes', 
                'pat.afp_id',
                'p.nombre as afp_nombre',
                'pat.comision_flujo',
                'pat.comision_mixta',
                'pat.seguro_vida',
                'pat.tipo_fondo',
                'pat.maximo_asegurado'
            ])
            ->first();

        if (!$template) {
            return response()->json(['success' => false, 'message' => 'Plantilla no encontrada'], 404);
        }

        return response()->json(['success' => true, 'data' => $template]);
    }
     public function storeEmployeeContributionTemplate(Request $request)
    {
        try {
            $data = $request->validate([
                'anio' => 'required|integer|min:2020|max:2030',
                'mes' => 'required|integer|min:1|max:12',
                'afp_id' => 'required|integer|exists:pension,id',
                'comision_flujo' => 'required|numeric|min:0|max:10',
                'comision_mixta' => 'required|numeric|min:0|max:10',
                'seguro_vida' => 'required|numeric|min:0|max:10',
                'tipo_fondo' => 'required|integer|min:1|max:3',
                'maximo_asegurado' => 'required|numeric|min:1000'
            ]);

            // Verificar que no existe duplicado para el mismo periodo y AFP
            $existe = DB::table('plantillas_aportes_trabajador')
                ->where('anio', $data['anio'])
                ->where('mes', $data['mes'])
                ->where('afp_id', $data['afp_id'])
                ->where('activo', 1)
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe una plantilla activa para esta AFP en el período seleccionado'
                ], 400);
            }

            $id = DB::table('plantillas_aportes_trabajador')->insertGetId($data);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla de aportes trabajador creada exitosamente',
                'id' => $id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la plantilla: ' . $e->getMessage()
            ], 500);
        }
    }
     public function updateEmployeeContributionTemplate(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'comision_flujo' => 'required|numeric|min:0|max:10',
                'comision_mixta' => 'required|numeric|min:0|max:10',
                'seguro_vida' => 'required|numeric|min:0|max:10',
                'tipo_fondo' => 'required|integer|min:1|max:3',
                'maximo_asegurado' => 'required|numeric|min:1000'
            ]);

            DB::table('plantillas_aportes_trabajador')
                ->where('id', $id)
                ->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla actualizada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }
      public function deleteEmployeeContributionTemplate($id)
    {
        try {
            DB::table('plantillas_aportes_trabajador')
                ->where('id', $id)
                ->update(['activo' => 0]);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ], 500);
        }
    }
       public function getEmployerContributionsTemplates(Request $request)
    {
        $año = $request->get('año', date('Y'));
        $mes = $request->get('mes', date('m'));
        
        $templates = DB::table('plantillas_aportes_empleador as pae')
            ->join('tipos_aportes_empleador as tae', 'pae.tipo_aporte_id', '=', 'tae.id')
            ->where('pae.anio', $año)
            ->where('pae.mes', $mes)
            ->where('pae.activo', 1)
            ->select([
                'pae.id',
                'pae.anio',
                'pae.mes',
                'pae.tipo_aporte_id',
                'tae.codigo',
                'tae.nombre',
                'tae.es_porcentaje',
                'pae.tasa_porcentaje',
                'pae.monto_fijo'
            ])
            ->get();

        return response()->json($templates);
    }
     public function showEmployerContributionTemplate($id)
    {
        $template = DB::table('plantillas_aportes_empleador as pae')
            ->join('tipos_aportes_empleador as tae', 'pae.tipo_aporte_id', '=', 'tae.id')
            ->where('pae.id', $id)
            ->where('pae.activo', 1)
            ->select([
                'pae.id',
                'pae.anio',
                'pae.mes',
                'pae.tipo_aporte_id',
                'tae.codigo',
                'tae.nombre',
                'tae.es_porcentaje',
                'pae.tasa_porcentaje',
                'pae.monto_fijo'
            ])
            ->first();

        if (!$template) {
            return response()->json(['success' => false, 'message' => 'Plantilla no encontrada'], 404);
        }

        return response()->json(['success' => true, 'data' => $template]);
    }
       public function storeEmployerContributionTemplate(Request $request)
    {
        try {
            $data = $request->validate([
                'anio' => 'required|integer|min:2020|max:2030',
                'mes' => 'required|integer|min:1|max:12',
                'tipo_aporte_id' => 'required|integer|exists:tipos_aportes_empleador,id',
                'tasa_porcentaje' => 'nullable|numeric|min:0|max:15',
                'monto_fijo' => 'nullable|numeric|min:0'
            ]);

            // Verificar que no existe duplicado
            $existe = DB::table('plantillas_aportes_empleador')
                ->where('anio', $data['anio'])
                ->where('mes', $data['mes'])
                ->where('tipo_aporte_id', $data['tipo_aporte_id'])
                ->where('activo', 1)
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe una plantilla activa para este tipo de aporte en el período seleccionado'
                ], 400);
            }

            $id = DB::table('plantillas_aportes_empleador')->insertGetId($data);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla de aportes empleador creada exitosamente',
                'id' => $id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la plantilla: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateEmployerContributionTemplate(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'tasa_porcentaje' => 'nullable|numeric|min:0|max:15',
                'monto_fijo' => 'nullable|numeric|min:0'
            ]);

            DB::table('plantillas_aportes_empleador')
                ->where('id', $id)
                ->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla actualizada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }
     public function deleteEmployerContributionTemplate($id)
    {
        try {
            DB::table('plantillas_aportes_empleador')
                ->where('id', $id)
                ->update(['activo' => 0]);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ], 500);
        }
    }

    // MÉTODOS PARA APLICAR APORTES A EMPLEADOS
    public function applyEmployeeContributions(Request $request, $template_id)
    {
        try {
            $empleados_seleccionados = $request->input('empleados', []);
            
            if (empty($empleados_seleccionados)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe seleccionar al menos un empleado'
                ], 400);
            }

            $template = DB::table('plantillas_aportes_trabajador')->find($template_id);
            if (!$template) {
                return response()->json([
                    'success' => false,
                    'message' => 'Plantilla no encontrada'
                ], 404);
            }

            $aplicaciones = [];
            foreach ($empleados_seleccionados as $empleado_id) {
                $aplicaciones[] = [
                    'empleado_id' => $empleado_id,
                    'plantilla_trabajador_id' => $template_id,
                    'tipo_plantilla' => 'TRABAJADOR',
                    'anio' => $template->anio,
                    'mes' => $template->mes,
                    'monto_calculado' => 0.00, // Se calculará en nómina
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            DB::table('aportes_aplicados_empleados')->insert($aplicaciones);

            return response()->json([
                'success' => true,
                'message' => 'Aportes aplicados exitosamente a ' . count($empleados_seleccionados) . ' empleados'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al aplicar aportes: ' . $e->getMessage()
            ], 500);
        }
    }
     public function applyEmployerContributions(Request $request, $template_id)
    {
        try {
            $empleados_seleccionados = $request->input('empleados', []);
            
            if (empty($empleados_seleccionados)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe seleccionar al menos un empleado'
                ], 400);
            }

            $template = DB::table('plantillas_aportes_empleador')->find($template_id);
            if (!$template) {
                return response()->json([
                    'success' => false,
                    'message' => 'Plantilla no encontrada'
                ], 404);
            }

            $aplicaciones = [];
            foreach ($empleados_seleccionados as $empleado_id) {
                $aplicaciones[] = [
                    'empleado_id' => $empleado_id,
                    'plantilla_empleador_id' => $template_id,
                    'tipo_plantilla' => 'EMPLEADOR',
                    'anio' => $template->anio,
                    'mes' => $template->mes,
                    'monto_calculado' => 0.00, // Se calculará en nómina
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            DB::table('aportes_aplicados_empleados')->insert($aplicaciones);

            return response()->json([
                'success' => true,
                'message' => 'Aportes aplicados exitosamente a ' . count($empleados_seleccionados) . ' empleados'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al aplicar aportes: ' . $e->getMessage()
            ], 500);
        }
    }
       public function getPensiones()
    {
        $pensiones = DB::table('pension')
            ->where('estado', 1)
            ->select('id', 'nombre')
            ->get();

        return response()->json($pensiones);
    }

    public function getTiposAportesEmpleador()
    {
        $tipos = DB::table('tipos_aportes_empleador')
            ->where('activo', 1)
            ->select('id', 'codigo', 'nombre', 'es_porcentaje', 'tasa_porcentaje', 'monto_fijo')
            ->get();

        return response()->json($tipos);
    }


}
