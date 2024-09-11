<?php

namespace App\Http\Controllers;

use App\Models\CodigoBasilea;
use Illuminate\Http\Request;

class CodigoBasileaController extends Controller
{
    public function index()
    {
        $codigos = CodigoBasilea::all();
        return view('modules.codigo-basilea', compact('codigos'));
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
}
