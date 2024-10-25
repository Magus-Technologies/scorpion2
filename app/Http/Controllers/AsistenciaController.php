<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Meses;
use App\Models\Tareo;
use App\Models\TipoAsistencia;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        $meses = Meses::all();
        $currentYear = date('Y');
        $mesActual = (int) date('m');
        $years = range($currentYear, $currentYear - 5);
        $tiposAsistencia = TipoAsistencia::all();
        return view('modules.estructura.asistencia', compact('meses', 'years', 'mesActual', 'tiposAsistencia'));
    }

    public function getEvents(Request $request)
    {
        $mes = $request->input('mes');
        $ano = $request->input('ano');

        $events = Asistencia::whereYear('fecha', $ano)
            ->whereMonth('fecha', $mes)
            ->get(['fecha', 'tipo_asistencia']);

        return response()->json(['events' => $events]);
    }

    public function save(Request $request)
    {
        // Validar los datos de entrada
        $validated = $request->validate([
            'selectedDate' => 'required|date',
            'empleadoId' => 'required|integer',
            'asistencia' => 'required|string',
        ]);

        // Buscar la asistencia existente para la fecha y empleado dados
        $asistencia = Asistencia::where('fecha', $validated['selectedDate'])
            ->where('empleado_id', $validated['empleadoId'])
            ->first();

        // Si se encuentra, actualizar; si no, crear una nueva
        // if ($asistencia &&($request->tieneIngreso !== "1" || ($asistencia->tipo_asistencia !== 'A' || $asistencia->tipo_asistencia !== 'S'))) {
        //     $asistencia->tipo_asistencia = $validated['asistencia'];
        //     $asistencia->save();
        // } else {
        $asistencia = new Asistencia();
        $asistencia->fecha = $validated['selectedDate'];
        $asistencia->empleado_id = $validated['empleadoId'];
        $asistencia->tipo_asistencia = $validated['asistencia'];
        if ($request->tipoDia) {
            $asistencia->tipo_dia = $request->tipoDia;
        }
        $asistencia->save();
        // }
        $tipo = TipoAsistencia::where('abreviatura', $asistencia->tipo_asistencia)->first();

        return response()->json(['success' => $asistencia, 'tipo' => $tipo]);
    }

    public function getAsistencias(Request $request)
    {
        // Recupera las asistencias basadas en mes, año y empleado_id
        $mes = $request->input('mes');
        $ano = $request->input('ano');
        $empleadoId = $request->input('empleadoId');

        // Define el rango de fechas para el mes solicitado
        $inicioMes = "{$ano}-{$mes}-01";
        $finMes = date('Y-m-t', strtotime($inicioMes)); // Último día del mes

        // Recupera las asistencias
        $asistencias = Asistencia::whereBetween('fecha', [$inicioMes, $finMes])
            ->where('empleado_id', $empleadoId)
            ->with('tipoDeAsistencia')
            ->get();

        // Prepara los eventos para FullCalendar
        $events = $asistencias->map(function ($asistencia) {
            $title = $asistencia->tipo_asistencia;
            if ($asistencia->tipo_asistencia == 'E' || $asistencia->tipo_asistencia == 'S') {
                $title = $asistencia->tipo_asistencia . ': ' . $asistencia->created_at->format('H:i');
            }
            return [
                'title' => $title, // Aquí puedes personalizar el título
                'start' => $asistencia->fecha,
                'color' => $asistencia->tipoDeAsistencia->color,   // A través de la relación
                'id' => $asistencia->id
            ];
        });


        return response()->json(['events' => $events]);
    }

    public function getOneAsistencia(Request $request)
    {
        $fechaInicio = Carbon::createFromFormat('d/m/Y', $request->fechaInicio)->format('Y-m-d');
        $fechaFin = Carbon::createFromFormat('d/m/Y', $request->fechaFin)->format('Y-m-d');
        $tipoAsistencias = TipoAsistencia::all();
        $conteos = Asistencia::where('empleado_id', $request->idEmpleado)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->selectRaw('tipo_asistencia, COUNT(*) as total')
            ->groupBy('tipo_asistencia')
            ->get()
            ->keyBy('tipo_asistencia');
        $resultado = [];
        foreach ($tipoAsistencias as $tipo) {
            $abreviatura = $tipo->abreviatura;
            $resultado[$abreviatura] = $conteos->has($abreviatura) ? $conteos->get($abreviatura)->total : 0;
        }
        $fecha = explode('/', $request->fechaFin);
        // $tareo = Tareo::where('id_empleado', $request->idEmpleado)->where('mes', $fecha[1])->where('year', $fecha[2])->get()[0] ?? [];
        // return response()->json(["asistencia" => $resultado, "tareo" => $tareo]);
    }

    public function asignarMasivamente(Request $request)
    {
        $empleadoId = $request->input('empleado_id');
        $mes = $request->input('mes');
        $anio = $request->input('anio');
        $tipoAsistenciaDefault = "A"; // Asistencia predeterminada
        $tipoAsistenciaDomingo = "D"; // Asistencia para domingos

        // Obtener el primer día del mes
        $primerDia = date('Y-m-01', strtotime("$anio-$mes-01"));

        // Obtener el último día del mes
        $ultimoDia = date('Y-m-t', strtotime("$anio-$mes-01"));

        // Crear un intervalo de fechas
        $fechas = CarbonPeriod::create($primerDia, $ultimoDia);

        foreach ($fechas as $fecha) {
            // Asignar "D" si es domingo, caso contrario "A"
            $tipoAsistencia = $fecha->isSunday() ? $tipoAsistenciaDomingo : $tipoAsistenciaDefault;

            Asistencia::updateOrCreate(
                ['empleado_id' => $empleadoId, 'fecha' => $fecha->format('Y-m-d')],
                ['tipo_asistencia' => $tipoAsistencia]
            );
        }

        return response()->json(['success' => true]);
    }

    public function getAsistenciaEntrada($empleadoId)
    {
        $asistencia = Asistencia::where('empleado_id', $empleadoId)->whereDate('fecha', Carbon::now())->get();
        return response()->json(count($asistencia));
    }
}
