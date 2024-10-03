<?php

namespace App\Http\Controllers;

use App\Models\AreaEmpresa;
use App\Models\Cargo;
use Illuminate\Http\Request;

class AreaEmpresaController extends Controller
{
    public function index($id)
    {
        $cargos = Cargo::all();
        return view('modules.estructura.areas-empresa', compact('id', 'cargos'));
    }

    public function store(Request $request)
    {
        AreaEmpresa::create($request->all());
        return redirect()->route('empresa.index')->with('success', 'Empresa creada con éxito.');
    }

    public function getAll(Request $request)
    {
        return response()->json(AreaEmpresa::where('id_planta', $request->id)->get());
    }

    public function show($id)
    {
        return response()->json(AreaEmpresa::find($id));
    }

    public function update(Request $request, $id)
    {
        $planta = AreaEmpresa::findOrFail($id);
        $planta->update($request->all());
        return response()->json($planta);
    }

    public function destroy($id)
    {
        $planta = AreaEmpresa::findOrFail($id);
        $planta->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
