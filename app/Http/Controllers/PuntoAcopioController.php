<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\CondicionContenedor;
use Illuminate\Http\Request;
use App\Models\PuntoAcopio;
use App\Models\Residuo;

class PuntoAcopioController extends Controller
{
    public function index()
    {
        $puntosAcopio = PuntoAcopio::all();
        $areas = Area::all();
        $condicionesContenedor = CondicionContenedor::all();
        return view('modules.punto-acopio', compact('puntosAcopio', 'areas', 'condicionesContenedor'));
    }

    public function store(Request $request)
    {
        $puntoAcopio = PuntoAcopio::create($request->all());
        return response()->json($puntoAcopio);
    }

    public function show($puntoAcopio)
    {
        return response()->json(PuntoAcopio::find($puntoAcopio));
    }

    public function update(Request $request, $id)
    {
        $puntoAcopio = PuntoAcopio::findOrFail($id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function destroy($id)
    {
        $puntoAcopio = PuntoAcopio::findOrFail($id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
