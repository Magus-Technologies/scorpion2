<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\TipoArea;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $tiposArea = TipoArea::all();
        return view('modules.estructura.areas', compact('tiposArea'));
    }

    public function showAll()
    {
        return response()->json(Area::all());
    }

    public function store(Request $request)
    {
        Area::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = Area::find($request->id);
        return response()->json($data);
    }

    public function updateOne(Request $request)
    {
        $puntoAcopio = Area::findOrFail($request->id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function delete(Request $request)
    {
        $puntoAcopio = Area::findOrFail($request->id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
