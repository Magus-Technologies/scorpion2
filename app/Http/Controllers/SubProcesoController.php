<?php

namespace App\Http\Controllers;

use App\Models\SubProcesos;
use Illuminate\Http\Request;

class SubProcesoController extends Controller
{
    public function index($id)
    {
        return view('modules.servicios.subprocesos', ['id' => $id]);
    }

    public function getAll(Request $request)
    {
        $subprocesos = SubProcesos::where('id_proceso', $request->id)->get();
        return response()->json($subprocesos);
    }

    public function store(Request $request)
    {
        SubProcesos::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = SubProcesos::find($request->id);
        return response()->json($data);
    }

    public function updateOne(Request $request)
    {
        $puntoAcopio = SubProcesos::findOrFail($request->id);
        $puntoAcopio->update($request->all());
        return response()->json($puntoAcopio);
    }

    public function destroy(Request $request)
    {
        $puntoAcopio = SubProcesos::findOrFail($request->id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
