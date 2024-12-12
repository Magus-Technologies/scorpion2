<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Empleado;
use App\Models\Tareo;
use App\Models\TipoAsistencia;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsistenciaDetalleController extends Controller
{
    public function index($id)
    {
        $empleado = Empleado::find($id);
        return view('modules.asistencia.detalle', compact('empleado', 'id'));
    }

    public function getOneAsistencia(Request $request)
    {
        if ($request->fecha_range) {
            $fechas = explode(' to ', $request->fecha_range);

            if (count($fechas) === 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[1]))->endOfDay();
            } else {
                return [];
            }
        } else {
            return [];
        }

        $resultado = DB::select("
                SELECT 
                    fecha,
                    CASE WHEN tipo_asistencia = 'E' or 'S' THEN 'Asistencia' ELSE 'Ausencia' END as incidencia,
                    MAX(CASE WHEN tipo_asistencia = 'E' THEN TIME(created_at) ELSE NULL END) AS ingreso,
                    MAX(CASE WHEN tipo_asistencia = 'S' THEN TIME(created_at) ELSE NULL END) AS salida,
                    SUM(he_25) AS he_25,
                    SUM(he_25) AS he_25,
                    SUM(he_35) AS he_35,
                    SUM(total_horas_laborados) AS total_dia
                FROM 
                    asistencias
                LEFT JOIN tareo ON tareo.id_empleado = asistencias.empleado_id
                WHERE 
                    DATE(fecha) BETWEEN '$startDate' AND '$endDate'
                    AND empleado_id = $request->id
                GROUP BY 
                    fecha
                ORDER BY 
                    fecha ASC
            ");


        return response()->json($resultado);

        // $tareo = Tareo::where('id_empleado', $request->id)->where('mes', $startDate->format('m'))->where('year', $startDate->format('Y'))->get()[0] ?? [];
    }
}
