<?php

namespace App\Http\Controllers;

use App\Models\Controles;
use Illuminate\Http\Request;

class ControlesController extends Controller
{
    public function index()
    {
        return view('modules.orden-trabajo.controles');
    }

    public function getAll()
    {
        $data = Controles::all();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        Controles::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = Controles::find($request->id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $controles = Controles::find($request->idModel);

        if (!$controles) {
            return response()->json(['error' => 'El control no fue encontrado', 'id' => $request->idModel], 404);
        }

        $controles->update($request->all());
        return response()->json($controles);
    }
    public function destroy(Request $request)
    {
        $residuo = Controles::findOrFail($request->id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
