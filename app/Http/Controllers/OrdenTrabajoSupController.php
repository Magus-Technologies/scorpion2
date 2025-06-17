<?php

namespace App\Http\Controllers;

use App\Models\Clasificacion;
use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Lugares;
use App\Models\OrdenPeligro;
use App\Models\OrdenPersonal;
use App\Models\OrdenPuntosAcopio;
use App\Models\OrdenTrabajo;
use App\Models\Peligro;
use App\Models\Planta;
use App\Models\PuntoAcopio;
use App\Models\Servicio;
use App\Models\ServicioEmpresa;
use App\Models\Usuario;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OrdenTrabajoSupController extends Controller
{
    public function index()
    {
        $empresas = EmpresaGlobal::all();
        $supervisores = Usuario::with(['rol', 'planta'])->where('planta',  Session::get('id_planta'))->get();
        $planta = Planta::find(Session::get('id_planta')) ?? '';
        $vehiculos = $planta ? Vehiculo::where('ubicacion', $planta->denominacion_planta)->get() : [];
        $puntosAcopio = PuntoAcopio::all();
        $clasificaciones = Clasificacion::all();
        $serviciosEmpresa = ServicioEmpresa::all();
        $peligros = Peligro::select(
            'peligros.id',
            'peligros.tipo',
            'peligros.nombre',
            're.nombre AS eliminacion',
            'ri.nombre AS ingenieria',
            'ra.nombre AS administrativo',
            'rs.nombre AS sustitucion',
            'rp.nombre AS epp'
        )
            ->leftJoin('peligro_riesgo_control AS pr', 'pr.id_peligro', '=', 'peligros.id')
            ->leftJoin('controles AS re', 're.id', '=', 'pr.id_control_eliminacion')
            ->leftJoin('controles AS ri', 'ri.id', '=', 'pr.id_control_ingenieria')
            ->leftJoin('controles AS ra', 'ra.id', '=', 'pr.id_control_administrativo')
            ->leftJoin('controles AS rs', 'rs.id', '=', 'pr.id_control_sustitucion')
            ->leftJoin('controles AS rp', 'rp.id', '=', 'pr.id_control_epp')
            ->get();
        $servicios = Servicio::with(['cotizacion', 'propuestasEconomicas', 'servicio'])->get();
        return view('modules.cotizacion.orden-trabajo-sup', compact('supervisores', 'vehiculos', 'puntosAcopio', 'peligros', 'clasificaciones', 'empresas', 'servicios', 'serviciosEmpresa'));
    }

    public function getAll(Request $request)
    {
        // Inicializar la consulta base con relaciones
        $query = OrdenTrabajo::with(['supervisor']);

        // Aplicar filtro de rango de fechas si existe
        if ($request->fecha_range) {
            $fechas = explode(' to ', $request->fecha_range);
            try {
                if (count($fechas) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[1]))->endOfDay();
                    $query->whereBetween('fecha_ejecucion', [$startDate, $endDate]);
                } else {
                    $singleDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $query->whereDate('fecha_ejecucion', $singleDate);
                }
            } catch (\Exception $e) {
                return response()->json(['error' => 'Formato de fecha inválido'], 400);
            }
        }

        // Filtro por empresa (desde la relación cotizacion)
        if ($request->filled('empresa')) {
            $query->where('empresa', $request->empresa);
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Restricción según el rol del usuario
        if (session('id_rol') !== 1) {
            $query->where('supervisor_responsable', session('nombre'));
        }

        // Obtener los resultados
        $ordenes = $query->get();

        return response()->json($ordenes);
    }

    public function getDetalleOrden(Request $request)
    {
        $codigo = $this->getCodigoOrden();
        $cotizacion = Cotizacion::find($request->id);
        $servicio = CotizacionServicio::find($request->idServicio);
        $supervisorServicio = Servicio::where('id_cotizacion', $request->id)->first();
        $supervisores = Empleado::where('sede', 'like', '%' . $cotizacion->planta_instalacion . '%')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        $empleados = Empleado::where('sede', 'like', '%' . $cotizacion->planta_instalacion . '%')->where('status', 'ACTIVO')->get();
        $vehiculos = Vehiculo::where('ubicacion', 'like', '%' . $cotizacion->planta_instalacion . '%')->get();

        $ordenesCreadas = OrdenTrabajo::where('id_servicio', $request->idServicioCoti)->count();
        $servicios = Servicio::where('id', $request->idServicioCoti)->first();
        $totalOrdenes = $servicios->dias_servicio - $ordenesCreadas;
        if ($totalOrdenes == 0) {
            return response()->json(['error' => 'No se puede crear más ordenes de trabajo para este servicio'], 400);
        }
        return response()->json(["codigo" => $codigo, "cotizacion" => $cotizacion, "servicio" => $servicio, 'supervisores' => $supervisores, 'vehiculos' => $vehiculos, 'empleados' => $empleados, 'supervisorServicio' => $supervisorServicio]);
    }

    public function getCodigoOrden()
    {
        // Obtener la última orden de trabajo
        $lastOrden = OrdenTrabajo::orderBy('id', 'desc')->first();

        // Inicializar el número de orden
        $nextNumber = 1; // Por defecto es 1

        // Si existe una orden previa, extraemos el número antes del guion
        if ($lastOrden) {
            $nextNumber = $lastOrden->id + 1;
        }

        // Obtener el año actual
        $currentYear = date('Y');

        // Formatear el código en el formato correcto
        return str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '-' . $currentYear;
    }

    public function store(Request $request)
    {
        $datosOrden = $request->except(['idsPersonal', 'idsPuntos', 'idsPeligros']);
        $orden = OrdenTrabajo::create($datosOrden);
        if ($request->idsPersonal) {
            foreach ($request->idsPersonal as $personal) {
                OrdenPersonal::create([
                    'id_orden' => $orden->id,
                    'id_personal' => $personal,
                ]);
            }
            OrdenPersonal::create([
                'id_orden' => $orden->id,
                'id_personal' => $request->lider_activdad,
            ]);
        }
        if ($request->idsPuntos) {
            foreach ($request->idsPuntos as $puntos) {
                OrdenPuntosAcopio::create([
                    'id_orden' => $orden->id,
                    'id_punto_acopio' => $puntos,
                ]);
            }
        }
        if ($request->idsPeligros) {
            foreach ($request->idsPeligros as $peligro) {
                OrdenPeligro::create([
                    'id_orden' => $orden->id,
                    'id_peligro' => $peligro,
                ]);
            }
        }
    }

    public function update(Request $request, $id)
    {
        $datosOrden = $request->except(['idsPersonal', 'idsPuntos', 'idsPeligros']);
        $orden = OrdenTrabajo::find($id);
        $orden->update($datosOrden);

        if ($request->idsPersonal) {
            $ordenesPersonal = OrdenPersonal::where('id_orden', $id)->get();
            if ($ordenesPersonal) {
                foreach ($ordenesPersonal as $orden) {
                    $orden->delete();
                }
            }
            foreach ($request->idsPersonal as $personal) {
                OrdenPersonal::create([
                    'id_orden' => $id,
                    'id_personal' => $personal,
                ]);
            }
            OrdenPersonal::create([
                'id_orden' => $id,
                'id_personal' => $request->lider_activdad,
            ]);
        }

        if ($request->idsPuntos) {
            $ordenesPuntos = OrdenPuntosAcopio::where('id_orden', $id)->get();
            if ($ordenesPuntos) {
                foreach ($ordenesPuntos as $orden) {
                    $orden->delete();
                }
            }
            foreach ($request->idsPuntos as $puntos) {
                OrdenPuntosAcopio::create([
                    'id_orden' => $id,
                    'id_punto_acopio' => $puntos,
                ]);
            }
        }

        if ($request->idsPeligros) {
            $ordenesPeligros = OrdenPeligro::where('id_orden', $id)->get();
            if ($ordenesPeligros) {
                foreach ($ordenesPeligros as $orden) {
                    $orden->delete();
                }
            }
            foreach ($request->idsPeligros as $peligro) {
                OrdenPeligro::create([
                    'id_orden' => $id,
                    'id_peligro' => $peligro,
                ]);
            }
        }
    }

    public function show($id)
    {
        $orden = OrdenTrabajo::with([
            'peligros.peligro',
            'peligros.peligro.riesgos.controlEliminacion',
            'peligros.peligro.riesgos.controlSustitucion',
            'peligros.peligro.riesgos.controlIngenieria',
            'peligros.peligro.riesgos.controlAdministrativo',
            'peligros.peligro.riesgos.controlEpp',
            'personal.personal',
            'puntosAcopio.puntoAcopio'
        ])->where('id', $id)->first();
        $planta = $orden->planta;
        $supervisores = Empleado::where('sede', 'like', '%' . $planta . '%')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        $empleados = Empleado::where('sede', 'like', '%' . $planta . '%')->where('status', 'ACTIVO')->get();
        $vehiculos = Vehiculo::where('ubicacion', 'like', '%' . $planta . '%')->get();
        $idPlanta = Planta::where('denominacion_planta', 'like', '%' . $planta . '%')->first()->id;
        $idEmpresa = EmpresaGlobal::where('razon_social', 'like', '%' . $orden->empresa . '%')->first()->id;
        $supervisor = Empleado::where('id',  $orden->supervisor_responsable)->first();
        return response()->json(['orden' => $orden, 'supervisores' => $supervisores, 'vehiculos' => $vehiculos, 'empleados' => $empleados, 'idPlanta' => $idPlanta, 'idEmpresa' => $idEmpresa, 'supervisor' => $supervisor]);
    }

    public function destroy($id)
    {
        $orden = OrdenTrabajo::where('id', $id)->first();
        $ordenesPersonal = OrdenPersonal::where('id_orden', $orden->id)->get();
        if ($ordenesPersonal) {
            foreach ($ordenesPersonal as $ordenP) {
                $ordenP->delete();
            }
        }

        $ordenesPuntos = OrdenPuntosAcopio::where('id_orden', $orden->id)->get();
        if ($ordenesPuntos) {
            foreach ($ordenesPuntos as $ordenPu) {
                $ordenPu->delete();
            }
        }

        $ordenesPeligros = OrdenPeligro::where('id_orden', $orden->id)->get();
        if ($ordenesPeligros) {
            foreach ($ordenesPeligros as $ordenPe) {
                $ordenPe->delete();
            }
        }

        $orden->delete();
    }

    public function getLugaresAcopio($nombre, $planta)
    {
        $lugares = Lugares::where('clasificacion', $nombre)->where('planta', 'like', '%' . $planta . '%')->get();
        return response()->json($lugares);
    }

    public function getEmpresaPlanta(Request $request)
    {
        $supervisorServicio = Empleado::where('sede', 'like', '%' . $request->planta . '%')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        $supervisores = Empleado::where('sede', 'like', '%' . $request->planta . '%')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        $empleados = Empleado::where('sede', 'like', '%' . $request->planta . '%')->where('status', 'ACTIVO')->get();
        $vehiculos = Vehiculo::where('ubicacion', 'like', '%' . $request->planta . '%')->get();
        return response()->json(['supervisorServicio' => $supervisorServicio, 'supervisores' => $supervisores, 'vehiculos' => $vehiculos, 'empleados' => $empleados]);
    }

    public function getEmpleadosyVehiculos(Request $request)
    {
        $empleados = Empleado::where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        $vehiculos = Vehiculo::all();
        return response()->json(['empleados' => $empleados, 'vehiculos' => $vehiculos]);
    }
}
