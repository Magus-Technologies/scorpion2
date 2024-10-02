<?php

namespace App\Http\Controllers;

use App\Models\Riesgo;
use Illuminate\Http\Request;

class RiesgoController extends Controller
{
    public function index()
    {
        return view('modules.orden-trabajo.riesgos');
    }

    public function getAll()
    {
        $data = Riesgo::all();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        Riesgo::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = Riesgo::find($request->id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $controles = Riesgo::find($request->idModel);

        if (!$controles) {
            return response()->json(['error' => 'El control no fue encontrado', 'id' => $request->idModel], 404);
        }

        $controles->update($request->all());
        return response()->json($controles);
    }
    public function destroy(Request $request)
    {
        $residuo = Riesgo::findOrFail($request->id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
