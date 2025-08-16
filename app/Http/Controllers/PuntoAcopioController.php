<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\AreaEmpresa;
use App\Models\CondicionContenedor;
use App\Models\Lugares;
use Illuminate\Http\Request;
use App\Models\PuntoAcopio;
use App\Models\Residuo;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class PuntoAcopioController extends Controller
{
    public function index()
    {

        $areas = AreaEmpresa::all();
        $condicionesContenedor = CondicionContenedor::all();
        $lugares = Lugares::all();
        return view('modules.recoleccion-residuos.punto-acopio', compact('areas', 'condicionesContenedor', 'lugares'));
    }

    public function getAllAcopio(Request $request)
    {
        $lugares = Lugares::where('clasificacion', 'PUNTOS DE ACOPIO')->get();
        $codigos = $lugares->pluck('codigo');

        $query = PuntoAcopio::withCount('detallesResiduos')
            ->withSum('detallesResiduos', 'cantidad')
            ->whereIn('codigo', $codigos);

        if ($request->has('empresa') && !empty($request->empresa)) {
            $query->where('area', $request->empresa);
        }

        if ($request->has('estado') && !empty($request->estado)) {
            $query->where('frecuencia', $request->estado);
        }

        if ($request->has('area') && !empty($request->area)) {
            $query->where('area', $request->area);
        }
        if ($request->has('planta') && !empty($request->planta)) {
            $query->where('planta', $request->planta);
        }

        $puntosAcopio = $query->get();

        return response()->json($puntosAcopio);
    }


    public function store(Request $request)
    {
        try {
            // Crear el nuevo registro sin la imagen primero
            $puntoAcopio = PuntoAcopio::create($request->except('image'));

            // Verificar si se ha subido una imagen
            if ($request->hasFile('image')) {
                // Guardar la imagen en la carpeta 'puntos_acopio' dentro del disco 'custom_public'
                $imagePath = $request->file('image')->store('puntos_acopio', 'custom_public');

                // Actualizar el registro con la ruta de la imagen
                $puntoAcopio->update(['image' => $imagePath]);
            }

            // Devolver la respuesta JSON con el registro creado
            return response()->json($puntoAcopio);
        } catch (\Illuminate\Database\QueryException $e) {
            // Manejar errores de base de datos
            if ($e->getCode() == '23000') { // Código de error para violaciones de clave única (MySQL)
                return response()->json(['error' => 'El registro con este nombre ya existe.'], 400);
            } else {
                return response()->json(['error' => 'Error al guardar el registro. Por favor, intente de nuevo.'], 500);
            }
        } catch (\Exception $e) {
            // Manejar otros errores
            return response()->json(['error' => 'Error al procesar la solicitud.' . $e], 500);
        }
    }

    public function show($puntoAcopio)
    {
        return response()->json(PuntoAcopio::find($puntoAcopio));
    }

    public function update(Request $request, $id)
    {
        $puntoAcopio = PuntoAcopio::findOrFail($id);

        $puntoAcopio->update($request->except('image'));

        if ($request->hasFile('image')) {
            // Guardar la imagen en la carpeta 'puntos_acopio' dentro del disco 'custom_public'
            $imagePath = $request->file('image')->store('puntos_acopio', 'custom_public');

            // Actualizar el registro con la ruta de la imagen
            $puntoAcopio->update(['image' => $imagePath]);
        }
        return response()->json($puntoAcopio);
    }

    public function destroy($id)
    {
        $puntoAcopio = PuntoAcopio::findOrFail($id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function getLugar($id)
    {
        $lugar = Lugares::where('id', $id)->first();
        return response()->json($lugar);
    }

    public function renderMap()
    {
        return view('modules.recoleccion-residuos.render-map');
    }

    public function renderCoordenadas()
    {
        $lugar = Lugares::where('clasificacion', 'PUNTOS DE ACOPIO')->get();
        $codigos = $lugar->pluck('codigo');
        $puntosAcopio = PuntoAcopio::withCount('detallesResiduos')
            ->withSum('detallesResiduos', 'cantidad')
            ->whereIn('codigo', $codigos)
            ->get();
        foreach ($puntosAcopio as $punto) {
            $lugar = Lugares::where('codigo', $punto->codigo)->first();
            $punto->lat = $lugar->lat;
            $punto->lon = $lugar->lon;
            $punto->vista = $lugar->vista;
            $punto->clasificacion = $lugar->clasificacion;
        }
        return response()->json($puntosAcopio);
    }

    public function obtenerPuntosAcopioHoy(Request $request)
    {
        // Obtener el día actual en formato de texto (lunes, martes, etc.)
        $diaHoy = Carbon::now()->format('l'); // Ejemplo: "Monday"

        // Mapeo de los días de la semana
        $diasSemana = [
            'Monday'    => 'lun',
            'Tuesday'   => 'mar',
            'Wednesday' => 'mie',
            'Thursday'  => 'jue',
            'Friday'    => 'vie',
            'Saturday'  => 'sab',
            'Sunday'    => 'dom'
        ];

        $campoDia = $diasSemana[$diaHoy] ?? null;

        if (!$campoDia) {
            return response()->json(['error' => 'No se pudo determinar el día actual'], 400);
        }

        // Obtener todos los lugares que coinciden con la planta
        $lugares = Lugares::where('planta', 'like', '%' . $request->planta . '%')->get();

        if ($lugares->isEmpty()) {
            return response()->json([]);
        }

        // Recoger todos los códigos de lugar
        $codigos = $lugares->pluck('codigo');

        // Obtener todos los puntos de acopio activos para el día actual y con código de lugar
        $puntosAcopioHoy = PuntoAcopio::whereIn('codigo', $codigos)
            ->where($campoDia, 1)
            ->get();

        if ($puntosAcopioHoy->isEmpty()) {
            return response()->json(['mensaje' => 'No hay puntos de acopio activos para hoy'], 200);
        }

        return response()->json($puntosAcopioHoy);
    }
}
