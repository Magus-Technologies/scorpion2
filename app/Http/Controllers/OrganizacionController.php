<?php

namespace App\Http\Controllers;

use App\Models\Organizacion;
use Illuminate\Http\Request;

class OrganizacionController extends Controller
{
    public function store(Request $request)
    {

        try {
            $organizacion = Organizacion::create($request->all());
            return response()->json($organizacion);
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

    public function getAll()
    {
        return response()->json(Organizacion::withCount('empresas')->get());
    }

    public function show($id)
    {
        return response()->json(Organizacion::find($id));
    }

    public function update(Request $request, $id)
    {
        $puntoAcopio = Organizacion::findOrFail($id);

        $puntoAcopio->update($request->all());
        
        return response()->json($puntoAcopio);
    }

    public function destroy($id)
    {
        $puntoAcopio = Organizacion::findOrFail($id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
