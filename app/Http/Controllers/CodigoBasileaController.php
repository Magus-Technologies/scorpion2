<?php

namespace App\Http\Controllers;

use App\Models\CodigoBasilea;
use App\Models\DetalleSub;
use Illuminate\Http\Request;

class CodigoBasileaController extends Controller
{
    public function index()
    {
        return view('modules.recoleccion-residuos.codigo-basilea');
    }

    public function store(Request $request)
    {
        $puntoAcopio = CodigoBasilea::create($request->all());
        return response()->json($puntoAcopio);
    }

    public function show($puntoAcopio)
    {
        return response()->json(CodigoBasilea::find($puntoAcopio));
    }

    public function update(Request $request, $id)
    {
        $puntoAcopio = CodigoBasilea::findOrFail($id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function destroy($id)
    {
        $puntoAcopio = CodigoBasilea::findOrFail($id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function buscarCodigo(Request $request)
    {
        $search = $request->get('q');

        // Busca coincidencias con el nombre del código basilea
        $resultados = CodigoBasilea::where('nombre', 'LIKE', '%' . $search . '%')->get();

        // Devuelve los resultados en formato JSON (vacío si no hay coincidencias)
        return response()->json($resultados);
    }

    // En CodigoBasileaController.php
    public function obtenerSubcodigos($name)
    {
        $codigoBaselias = CodigoBasilea::with('detallesSub')
            ->where('nombre', $name)
            ->get();
        foreach ($codigoBaselias as $codigoBasilea) {
            // Accede a los detallesSub para cada código
            $detallesSub = $codigoBasilea->detallesSub;
            return response()->json($detallesSub);
        }

        return response()->json([], 404);
    }

    public function obtenerDescripcion(Request $request)
    {
        return response()->json(DetalleSub::find($request->id));
    }

    public function getAll()
    {
        $codigos = CodigoBasilea::withCount('detallesSub')->get();
        return response()->json($codigos);
    }
}
