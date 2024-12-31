<?php

namespace App\Http\Controllers;

use App\Models\ActividadServicio;
use App\Models\Proceso;
use App\Models\SubProcesos;
use Illuminate\Http\Request;

class ActividadServicioController extends Controller
{
    public function index()
    {
        $procesos = Proceso::all();
        return view('modules.servicios.index', compact('procesos'));
    }

    public function getAll()
    {
        $actividades = ActividadServicio::all();
        return response()->json($actividades);
    }

    public function store(Request $request)
    {
        ActividadServicio::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = ActividadServicio::find($request->id);
        return response()->json($data);
    }

    public function updateOne(Request $request)
    {
        $puntoAcopio = ActividadServicio::findOrFail($request->id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function destroy(Request $request)
    {
        $puntoAcopio = ActividadServicio::findOrFail($request->id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function getSubprocesos(Request $request)
    {
        $proceso = Proceso::where('nombre', $request->proceso)->first()->id;
        $subprocesos = SubProcesos::where('id_proceso', $proceso)->get();
        return response()->json($subprocesos);
    }
}
