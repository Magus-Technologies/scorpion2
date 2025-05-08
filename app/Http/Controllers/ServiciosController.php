<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Planta;
use App\Models\Servicio;
use App\Models\Usuario;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Svg\Tag\Rect;

class ServiciosController extends Controller
{
    public function index()
    {
        $empresas = EmpresaGlobal::all();
        $planta = Planta::find(Session::get('id_planta'));
        $vehiculos = Vehiculo::where('ubicacion', $planta->denominacion_planta)->get();
        return view('modules.cotizacion.servicios', compact('vehiculos', 'empresas'));
    }

    public function getAll(Request $request)
    {
        $query = DB::table('cotizacion_servicio')
            ->join('cotizaciones', 'cotizaciones.id', '=', 'cotizacion_servicio.id_cotizacion')
            ->join('propuesta_economica', 'propuesta_economica.id_cotizacion', '=', 'cotizacion_servicio.id_cotizacion')
            ->leftJoin('servicios', 'servicios.id_servicio_coti', '=', 'cotizacion_servicio.id')
            ->select(
                'cotizaciones.id as id_cotizacion',
                'servicios.id as id_servicio',
                'cotizacion_servicio.id as id_coti_servicio',
                'cotizacion_servicio.nombre',
                'cotizaciones.fecha_aprobacion',
                'servicios.frecuencia',
                'cotizaciones.empresa_compania',
                'cotizaciones.planta_instalacion',
                'propuesta_economica.costo_total',
                'propuesta_economica.propuesta_pdf',
                'servicios.estado'
            )
            ->where('cotizaciones.estado', 2)
            ->where('cotizacion_servicio.estado', 1);

        // Filtro por fecha (rango)
        if ($request->filled('fecha_range')) {
            $fechas = explode(' - ', $request->fecha_range);
            if (count($fechas) == 2) {
                $fecha_inicio = date('Y-m-d', strtotime($fechas[0]));
                $fecha_fin = date('Y-m-d', strtotime($fechas[1]));
                $query->whereBetween('cotizaciones.fecha_aprobacion', [$fecha_inicio, $fecha_fin]);
            }
        }

        // Filtro por empresa
        if ($request->filled('empresa')) {
            $query->where('cotizaciones.empresa_compania', $request->empresa);
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('servicios.estado', $request->estado);
        }

        $resultados = $query->get();

        return response()->json($resultados);
    }

    public function store(Request $request)
    {

        Servicio::updateOrCreate([
            'id_cotizacion' => $request->id_cotizacion,
            'id_servicio_coti' => $request->id_servicio_coti
        ], [
            'fecha_programada' => $request->fecha_programada,
            'fecha_finaliza' => $request->fecha_finaliza,
            'dias_servicio' => $request->dias_servicio,
            'frecuencia' => $request->frecuencia,
            'responsable' => $request->responsable,
            'empresa' => $request->empresa,
            'planta' => $request->planta,
        ]);

        $cotizacion = Cotizacion::findOrFail($request->id_cotizacion);
        $cotizacion->estado = 2;
        $cotizacion->fecha_aprobacion = Carbon::now();
        $cotizacion->save();
    }

    public function update(Request $request)
    {
        $servicio = Servicio::where('id_cotizacion', $request->id_cotizacion)->where('id_servicio_coti', $request->id_servicio_coti)->first();
        $servicio->update($request->all());

        $cotizacion = Cotizacion::findOrFail($request->id_cotizacion);
        $cotizacion->estado = 2;
        $cotizacion->fecha_aprobacion = Carbon::now();
        $cotizacion->save();

        return response()->json($servicio);
    }

    public function show($id, $idServicio)
    {
        $servicio = Cotizacion::with(['propuestasEconomicas', 'servicio'])->where('estado', 2)->where('id', $id)->first();
        $servicios = CotizacionServicio::find($idServicio);
        $empleados = Empleado::where('sede', 'like', '%' . $servicio->planta_instalacion . '%')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        return response()->json(["servicio" => $servicio, 'empleados' => $empleados, 'servicios' => $servicios]);
    }

    public function showCotizacion($id, $idServicio)
    {
        $cotizacion = Cotizacion::findOrFail($id);
        $servicio = CotizacionServicio::find($idServicio);
        $empleados = Empleado::where('sede', 'like', '%' . $cotizacion->planta_instalacion . '%')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();

        return response()->json(["cotizacion" => $cotizacion, 'empleados' => $empleados, 'servicio' => $servicio]);
    }

    public function destroy($id)
    {
        $sucursal = Servicio::findOrFail($id);
        $sucursal->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function change($id)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->estado = 3;
        $servicio->save();
        return response()->json($servicio);
    }

    public function getEmpleadosPlanta(Request $request)
    {
        $empleados = Empleado::where('sede', 'like', '%' . $request->planta . '%')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        return response()->json($empleados);
    }
}
