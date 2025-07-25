<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoResiduo;

class TipoResiduoController extends Controller
{
    public function index()
    {
        return view('modules.recoleccion-residuos.tipos-residuos');
    }

    public function getAll(Request $request)
    {
        $tipos = TipoResiduo::orderBy('id', 'asc')->get();
        return response()->json($tipos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'color' => 'nullable|string|max:10',
            'es_reaprovechable' => 'required|boolean',
            'es_peligroso' => 'required|boolean',
            'estado' => 'required|boolean',
            'descripcion' => 'nullable|string',
        ]);

        $tipo = TipoResiduo::create($request->all());
        return response()->json($tipo);
    }

    public function getOne(Request $request)
    {
        $tipo = TipoResiduo::findOrFail($request->id);
        return response()->json($tipo);
    }

    public function update(Request $request)
    {
        // $request->validate([
        //     'id' => 'required|integer|exists:tipos_residuos,id',
        //     'nombre' => 'required|string|max:255',
        //     'color' => 'nullable|string|max:10',
        //     'es_reaprovechable' => 'required|boolean',
        //     'es_peligroso' => 'required|boolean',
        //     'estado' => 'required|boolean',
        //     'descripcion' => 'nullable|string',
        // ]);

        $tipo = TipoResiduo::findOrFail($request->id);
        $tipo->update($request->all());
        return response()->json($tipo);
    }

    public function delete(Request $request)
    {
        $tipo = TipoResiduo::findOrFail($request->id);
        $tipo->delete();
        return response()->json(['success' => true]);
    }
}