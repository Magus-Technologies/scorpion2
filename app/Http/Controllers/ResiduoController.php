<?php

namespace App\Http\Controllers;

use App\Models\Medida;
use App\Models\Residuo;
use App\Models\TipoResiduo;
use Illuminate\Http\Request;

class ResiduoController extends Controller
{
    public function index()
    {
        $residuos = Residuo::all();
        $medidas = Medida::all();
        $tipoResiduo = TipoResiduo::all();

        return view('modules.residuos', compact('residuos', 'medidas', 'tipoResiduo'));
    }

    public function store(Request $request)
    {
        $residuo = Residuo::create($request->all());
        return response()->json($residuo);
    }

    public function show($id)
    {
        $residuo = Residuo::findOrFail($id);
        return response()->json($residuo);
    }

    public function update(Request $request, $id)
    {
        $residuo = Residuo::findOrFail($id);
        $residuo->update($request->all());
        return response()->json($residuo);
    }

    public function destroy($id)
    {
        $residuo = Residuo::findOrFail($id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
