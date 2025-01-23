<?php

namespace App\Http\Controllers;

use App\Models\ActividadServicio;
use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Planta;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CotizacionesController extends Controller
{
    public function index()
    {
        $empresas = EmpresaGlobal::all();
        $obreros = Empleado::where('categoria', 'OBRERO')->get();
        $empleados = Empleado::where('categoria', 'EMPLEADO')->get();
        $servicios = ActividadServicio::all();
        return view('modules.cotizacion.index', compact('empresas', 'obreros', 'empleados', 'servicios'));
    }

    public function getAll(Request $request)
    {
        $query = Cotizacion::query();

        // Incluir la relación propuestasEconomicas
        $query->with('propuestasEconomicas:id,id_cotizacion,propuesta_pdf');

        // Filtros según los parámetros del request
        if ($request->empresa) {
            $query->where('empresa_compania', $request->empresa);
        }

        if ($request->estado) {
            $query->where('estado', $request->estado);
        }

        // Verificar si el rango de fechas está presente y tiene el formato esperado
        if ($request->fecha_range) {
            $fechas = explode(' to ', $request->fecha_range);

            // Verificar que se hayan pasado dos fechas
            if (count($fechas) === 2) {
                try {
                    $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[1]))->endOfDay();
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Formato de fecha inválido'], 400);
                }
            } else {
                try {
                    $singleDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $query->whereDate('created_at', $singleDate);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Formato de fecha inválido'], 400);
                }
            }
        }

        // Obtener las cotizaciones
        $cotizaciones = $query->get();

        // Formatear las cotizaciones
        $cotizaciones = $cotizaciones->map(function ($cotizacion) {
            // Convertir a array y agregar fecha_creada
            $cotizacionArray = $cotizacion->toArray();
            $cotizacionArray['fecha_creada'] = $cotizacion->created_at->format('d/m/Y');

            // Extraer los PDFs de las propuestas
            $cotizacionArray['propuestas_pdf'] = $cotizacion->propuestasEconomicas->pluck('propuesta_pdf');

            return $cotizacionArray;
        });

        return response()->json($cotizaciones);
    }

    public function getCodigoCotizacion()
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
        return response()->json(['message' => 'Residuo eliminado con éxito']);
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
}
