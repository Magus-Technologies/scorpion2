<?php

namespace App\Http\Controllers;

use App\Models\ActividadServicio;
use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Organizacion;
use App\Models\Planta;
use App\Models\Servicio;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CotizacionesController extends Controller
{
    public function index()
    {
        $organizaciones = Organizacion::all();
        $empresas = EmpresaGlobal::all();
        $obreros = Empleado::where('categoria', 'OBRERO')->where('status', 'ACTIVO')->get();
        $empleados = Empleado::where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get();
        $servicios = ActividadServicio::all();
        return view('modules.cotizacion.index', compact('empresas', 'obreros', 'empleados', 'servicios', 'organizaciones'));
    }

    public function getAll(Request $request)
    {
        $query = Cotizacion::query()
            ->leftJoin('ventas', 'cotizaciones.id', '=', 'ventas.id_coti')
            ->select('cotizaciones.*', 'ventas.id_venta as id_venta')
            ->with('propuestasEconomicas:id,id_cotizacion,propuesta_pdf');

        // Aplicar filtros
        if ($request->empresa) {
            $query->where('cotizaciones.empresa_compania', $request->empresa);
        }

        if ($request->estado) {
            $query->where('cotizaciones.estado', $request->estado);
        }

        if ($request->fecha_range) {
            $fechas = explode(' to ', $request->fecha_range);
            if (count($fechas) === 2) {
                try {
                    $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[1]))->endOfDay();
                    $query->whereBetween('cotizaciones.created_at', [$startDate, $endDate]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Formato de fecha inválido'], 400);
                }
            } else {
                try {
                    $singleDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $query->whereDate('cotizaciones.created_at', $singleDate);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Formato de fecha inválido'], 400);
                }
            }
        }

        // Obtener los datos
        $cotizaciones = $query->get();

        // Formatear las cotizaciones
        $cotizaciones = $cotizaciones->map(function ($cotizacion) {
            $cotizacionArray = $cotizacion->toArray();
            $cotizacionArray['fecha_creada'] = \Carbon\Carbon::parse($cotizacion['created_at'])->format('d/m/Y');
            $cotizacionArray['propuestas_pdf'] = $cotizacion['propuestasEconomicas']->pluck('propuesta_pdf');
            return $cotizacionArray;
        });

        return response()->json($cotizaciones);
    }


    public function getCodigoCotizacion($es_api = false)
    {
        // Obtener la última cotización
        $lastCotizacion = Cotizacion::orderBy('id', 'desc')->first();

        // Inicializar el número de la cotización
        $nextNumber = 1; // Por defecto es 1

        // Si existe una cotización anterior, extraemos el número
        if ($lastCotizacion) {
            // Usar una expresión regular para obtener el número antes del guion
            preg_match('/(\d+)-/', $lastCotizacion->cotizacion_numero, $matches);

            // Si se encontró un número, incrementamos
            if (isset($matches[1])) {
                $nextNumber = intval($matches[1]) + 1;
            }
        }

        // Obtener el año actual
        $currentYear = date('Y');
        if ($es_api) {
            return str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '-' . $currentYear;
        }
        // Formatear el código en el formato deseado
        return response()->json(str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '-' . $currentYear);
    }


    public function store(Request $request)
    {
        $cotizacion = Cotizacion::create($request->except(['servicios']));
        if ($request->servicios) {
            foreach ($request->servicios as $servicio) {
                CotizacionServicio::create([
                    'id_cotizacion' => $cotizacion->id,
                    'id_servicio' => $servicio["id"],
                    'nombre' => $servicio["nombre"],
                    'descripcion' => $servicio["detalle"],
                ]);
            }
        }
        return response()->json($cotizacion);
    }

    public function show($id)
    {
        $cotizacion = Cotizacion::with(['servicios'])->findOrFail($id);
        return response()->json($cotizacion);
    }

    public function update(Request $request, $id)
    {
        $cotizacion = Cotizacion::findOrFail($id);
        $cotizacion->update($request->except(['servicios']));

        if ($request->servicios) {
            $cotizacionServicio = CotizacionServicio::where('id_cotizacion', $cotizacion->id)->get();
            if ($cotizacionServicio) {
                foreach ($cotizacionServicio as $ser) {
                    $ser->delete();
                }
            }
            foreach ($request->servicios as $servicio) {
                CotizacionServicio::create([
                    'id_cotizacion' => $cotizacion->id,
                    'id_servicio' => $servicio["id"],
                    'nombre' => $servicio["nombre"],
                    'descripcion' => $servicio["detalle"],
                ]);
            }
        }
        return response()->json($cotizacion);
    }

    public function destroy($id)
    {
        $residuo = Cotizacion::findOrFail($id);
        $residuo->delete();
        return response()->json(['message' => 'Cotizacion eliminada con exito'], 200);
    }

    public function updateEstado(Request $request)
    {
        $cotizacion = Cotizacion::findOrFail($request->id);
        $cotizacion->estado = 3;
        $cotizacion->fecha_aprobacion = Carbon::now();
        $cotizacion->save();
        return response()->json($cotizacion);
    }

    public function getPlanta(Request $request)
    {
        if (!$request->id) {
            $id = EmpresaGlobal::where('razon_social', $request->nombre)->first()->id;
        } else {
            $id = $request->id;
        }
        return response()->json(Planta::where('id_empresa', $id)->get());
    }

    public function create(Request $request)
    {
        $codigo = $this->getCodigoCotizacion(true);
        return response()->json([
            'codigo' => $codigo,
            // 'empresas' => EmpresaGlobal::all(),
            // 'obreros' => Empleado::where('categoria', 'OBRERO')->where('status', 'ACTIVO')->get(),
            'empleados' =>  Empleado::select('nombre_completo')->where('categoria', 'EMPLEADO')->where('status', 'ACTIVO')->get(),
            'servicios' => ActividadServicio::select('id', 'actividad')->get(),
            // 'organizaciones' => Organizacion::all(),
        ]);
    }
}
