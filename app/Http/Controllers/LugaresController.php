<?php

namespace App\Http\Controllers;

use App\Models\AreaEmpresa;
use App\Models\Clasificacion;
use App\Models\CondicionContenedor;
use App\Models\Lugares;
use App\Models\Planta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LugaresController extends Controller
{
    public function index()
    {
        $condicionesContenedor = CondicionContenedor::all();
        $plantas = Planta::all();
        $clasificaciones = Clasificacion::all();
        return view('modules.estructura.lugares', compact('plantas', 'condicionesContenedor', 'clasificaciones'));
    }

    public function getAll()
    {
        $data = Lugares::all();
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

    public function renderCoordenadas()
    {
        return response()->json(Lugares::select('lugar', 'lat', 'lon', 'vista')->get());
    }
}
