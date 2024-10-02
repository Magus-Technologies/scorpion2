<?php

namespace App\Http\Controllers;

use App\Models\CargosEmpresa;
use Illuminate\Http\Request;

class CargosEmpresaController extends Controller
{
    public function index()
    {
        return view('modules.controles');
    }

    public function getAll()
    {
        $data = CargosEmpresa::all();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        CargosEmpresa::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = CargosEmpresa::find($request->id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $controles = CargosEmpresa::find($request->idModel);

        if (!$controles) {
            return response()->json(['error' => 'El control no fue encontrado', 'id' => $request->idModel], 404);
        }

        $controles->update($request->all());
        return response()->json($controles);
    }
    public function destroy(Request $request)
    {
        $residuo = CargosEmpresa::findOrFail($request->id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
