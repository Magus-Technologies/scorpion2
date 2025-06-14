<?php

namespace App\Http\Controllers;

use App\Models\AreaEmpresa;
use App\Models\Clasificacion;
use App\Models\CondicionContenedor;
use App\Models\EmpresaGlobal;
use App\Models\Lugares;
use App\Models\Planta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LugaresController extends Controller
{
    public function index()
    {
        $areas = AreaEmpresa::all();
        $condicionesContenedor = CondicionContenedor::all();
        $plantas = Planta::all();
        $clasificaciones = Clasificacion::all();
        $empresas = EmpresaGlobal::all();
        return view('modules.estructura.lugares', compact('plantas', 'condicionesContenedor', 'clasificaciones', 'areas', 'empresas'));
    }

    public function getAll(Request $request)
    {
        $query = Lugares::query();

        if ($request->filled('areaFiltro')) {
            $query->where('area', $request->areaFiltro);
        }
        if ($request->filled('plantaFiltro')) {
            $query->where('planta', $request->plantaFiltro);
        }
        if ($request->filled('clasificacionFiltro')) {
            $query->where('clasificacion', $request->clasificacionFiltro);
        }

        $data = $query->get();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        // Validar si el código ya existe
        $existeCodigo = Lugares::where('codigo', $request->codigo)->exists();

        if ($existeCodigo) {
            return response()->json(['error' => 'El código ya existe'], 422);
        }

        // Manejo de la imagen
        if ($request->hasFile('vista')) {
            $imagePath = $request->file('vista')->store('vista', 'custom_public');
        }

        // Crear el lugar con los datos del formulario
        Lugares::create([
            'planta' => $request->planta,
            'area' => $request->area,
            'codigo' => $request->codigo,
            'lugar' => $request->lugar,
            'lat' => $request->lat,
            'lon' => $request->lon,
            'vista' => isset($imagePath) ? $imagePath : null,
            'clasificacion' => $request->clasificacion,
            'techo' => $request->techo,
            'puerta' => $request->puerta,
            'rejas_cerco' => $request->rejas_cerco,
            'seguros' => $request->seguros,
            'rampa_base' => $request->rampa_base,
            'bandejas' => $request->bandejas,
            'panel_cartillas' => $request->panel_cartillas,
            'senalitica' => $request->senalitica,
            'iluminacion' => $request->iluminacion,
            'ventilacion' => $request->ventilacion,
            'obs' => $request->obs,
            'capacidad' => $request->capacidad,
            'responsable' => $request->responsable,
            'asignado' => $request->asignado,
            'frecuencia' => $request->frecuencia,
            'lun' => $request->lun,
            'mar' => $request->mar,
            'mie' => $request->mie,
            'jue' => $request->jue,
            'vie' => $request->vie,
            'sab' => $request->sab,
            'dom' => $request->dom,
            'detalles' => $request->detalles
        ]);

        return response()->json(['success' => 'Lugar creado correctamente']);
    }

    public function getOne(Request $request)
    {
        $data = Lugares::find($request->id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        // Buscar el lugar que se va a actualizar
        $controles = Lugares::find($request->idModel);

        if (!$controles) {
            return response()->json(['error' => 'El lugar no fue encontrado', 'id' => $request->idModel], 404);
        }

        // Manejo de la imagen: solo actualizar si hay una nueva imagen
        if ($request->hasFile('vista')) {
            // Eliminar la imagen anterior si existe
            if ($controles->vista && Storage::exists($controles->vista)) {
                Storage::delete($controles->vista);
            }

            // Obtener la nueva imagen y guardarla
            $imagePath = $request->file('vista')->store('vista', 'custom_public');
        }

        // Actualizar el lugar con los datos del formulario
        $controles->update([
            'planta' => $request->planta,
            'area' => $request->area,
            'codigo' => $request->codigo,
            'lugar' => $request->lugar,
            'lat' => $request->lat,
            'lon' => $request->lon,
            'vista' => isset($imagePath) ? $imagePath : $controles->vista,
            'clasificacion' => $request->clasificacion,
            'techo' => $request->techo,
            'puerta' => $request->puerta,
            'rejas_cerco' => $request->rejas_cerco,
            'seguros' => $request->seguros,
            'rampa_base' => $request->rampa_base,
            'bandejas' => $request->bandejas,
            'panel_cartillas' => $request->panel_cartillas,
            'senalitica' => $request->senalitica,
            'iluminacion' => $request->iluminacion,
            'ventilacion' => $request->ventilacion,
            'obs' => $request->obs,
            'capacidad' => $request->capacidad,
            'responsable' => $request->responsable,
            'asignado' => $request->asignado,
            'frecuencia' => $request->frecuencia,
            'lun' => $request->lun,
            'mar' => $request->mar,
            'mie' => $request->mie,
            'jue' => $request->jue,
            'vie' => $request->vie,
            'sab' => $request->sab,
            'dom' => $request->dom,
            'detalles' => $request->detalles
        ]);

        return response()->json(['success' => 'Lugar actualizado correctamente']);
    }

    public function destroy(Request $request)
    {
        $residuo = Lugares::findOrFail($request->id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function getAreas(Request $request)
    {
        $planta = Planta::where('denominacion_planta', $request->planta)->first();
        $data = AreaEmpresa::where('id_planta', $planta->id)->get();
        return response()->json($data);
    }

    public function renderMap()
    {
        return view('modules.estructura.render-map');
    }

    public function renderCoordenadas(Request $request)
    {
        $query = Lugares::query();

        if ($request->filled('planta')) {
            $query->where('planta', $request->planta);
        }

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        if ($request->filled('clasificacion')) {
            $query->where('clasificacion', $request->clasificacion);
        }

        return response()->json($query->get());
    }

    public function getEmpresaTipo(Request $request)
    {
        $lugares = EmpresaGlobal::where('condicion', $request->tipo)->get();
        return response()->json($lugares);
    }
}
