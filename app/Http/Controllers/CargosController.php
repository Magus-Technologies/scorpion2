<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\TipoCargo;
use Illuminate\Http\Request;

class CargosController extends Controller
{
    public function index()
    {
        $tiposCago = TipoCargo::all();
        return view('modules.estructura.cargos', compact('tiposCago'));
    }

    public function showAll()
    {
        return response()->json(Cargo::all());
    }

    public function store(Request $request)
    {
        Cargo::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = Cargo::find($request->id);
        return response()->json($data);
    }

    public function updateOne(Request $request)
    {
        $puntoAcopio = Cargo::findOrFail($request->id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function delete(Request $request)
    {
        $puntoAcopio = Cargo::findOrFail($request->id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
