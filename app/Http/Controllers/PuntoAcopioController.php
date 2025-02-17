<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\AreaEmpresa;
use App\Models\CondicionContenedor;
use App\Models\Lugares;
use Illuminate\Http\Request;
use App\Models\PuntoAcopio;
use App\Models\Residuo;
use Illuminate\Support\Facades\Session;

class PuntoAcopioController extends Controller
{
    public function index()
    {
        $puntosAcopio = PuntoAcopio::withCount('detallesResiduos')->get();
        $areas = AreaEmpresa::where('id_planta', Session('id_planta'))->get();
        $condicionesContenedor = CondicionContenedor::all();
        $lugares = Lugares::all();
        return view('modules.recoleccion-residuos.punto-acopio', compact('puntosAcopio', 'areas', 'condicionesContenedor', 'lugares'));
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

    public function getLugar($id){
        $lugar = Lugares::where('id', $id)->first();
        return response()->json($lugar);
    }
}
