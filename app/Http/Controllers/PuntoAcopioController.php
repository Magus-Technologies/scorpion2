<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\CondicionContenedor;
use Illuminate\Http\Request;
use App\Models\PuntoAcopio;
use App\Models\Residuo;

class PuntoAcopioController extends Controller
{
    public function index()
    {
        $puntosAcopio = PuntoAcopio::withCount('detallesResiduos')->get();
        $areas = Area::all();
        $condicionesContenedor = CondicionContenedor::all();
        return view('modules.punto-acopio', compact('puntosAcopio', 'areas', 'condicionesContenedor'));
    }

    public function store(Request $request)
    {
        try {
            // Crear el nuevo registro
            $puntoAcopio = PuntoAcopio::create($request->all());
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
            return response()->json(['error' => 'Error al procesar la solicitud.'], 500);
        }
    }

    public function show($puntoAcopio)
    {
        return response()->json(PuntoAcopio::find($puntoAcopio));
    }

    public function update(Request $request, $id)
    {
        $puntoAcopio = PuntoAcopio::findOrFail($id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function destroy($id)
    {
        $puntoAcopio = PuntoAcopio::findOrFail($id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
