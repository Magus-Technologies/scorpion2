<?php

namespace App\Http\Controllers;

use App\Models\Peligro;
use Illuminate\Http\Request;

class PeligroController extends Controller
{
    public function index()
    {
        return view('modules.orden-trabajo.peligros');
    }

    public function getAll()
    {
        $data = Peligro::all();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        Peligro::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = Peligro::find($request->id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $controles = Peligro::find($request->idModel);

        if (!$controles) {
            return response()->json(['error' => 'El control no fue encontrado', 'id' => $request->idModel], 404);
        }

        $controles->update($request->all());
        return response()->json($controles);
    }
    public function destroy(Request $request)
    {
        $residuo = Peligro::findOrFail($request->id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
