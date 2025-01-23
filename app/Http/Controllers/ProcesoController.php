<?php

namespace App\Http\Controllers;

use App\Models\Proceso;
use Illuminate\Http\Request;

class ProcesoController extends Controller
{
    public function index()
    {
        return view('modules.servicios.procesos');
    }

    public function showAll()
    {
        $procesos = Proceso::withCount('actividades')->get();
        return response()->json($procesos);
    }

    public function store(Request $request)
    {
        Proceso::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = Proceso::find($request->id);
        return response()->json($data);
    }

    public function updateOne(Request $request)
    {
        $puntoAcopio = Proceso::findOrFail($request->id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function delete(Request $request)
    {
        $puntoAcopio = Proceso::findOrFail($request->id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
