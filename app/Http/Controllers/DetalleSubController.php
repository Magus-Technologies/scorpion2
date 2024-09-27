<?php

namespace App\Http\Controllers;

use App\Models\CodigoBasilea;
use App\Models\CodigoBasileaSub;
use App\Models\DetalleSub;
use Illuminate\Http\Request;

class DetalleSubController extends Controller
{
    public function get()
    {
        return response()->json(compact('contenedor', 'medida', 'material', 'tipoResiduo'));
    }

    public function store(Request $request)
    {
        $codigoExistente = DetalleSub::where('sub_codigo', $request->sub_codigo)->first();

        if ($codigoExistente) {
            // Si el código ya existe, retorna una respuesta de error
            return response()->json([
                'message' => 'El código Basilea ya existe.',
                'status' => 'error'
            ], 400);
        }
        
        $detalle = DetalleSub::create([
            'nombre' => $request->nombre,
            'sub_codigo' => $request->sub_codigo
        ]);
        $puntoAcopioId = $request->punto_acopio_id;
        $puntoAcopio = CodigoBasilea::findOrFail($puntoAcopioId);
        $puntoAcopio->detallesSub()->attach($detalle->id);

        return response()->json([
            'detalle' => $detalle,
            'punto_acopio' => $puntoAcopio,
        ]);
    }

    public function getAll(Request $request)
    {
        $puntoAcopio = CodigoBasilea::findOrFail($request->id);

        $detallesResiduos = $puntoAcopio->detallesSub()->get();

        return response()->json($detallesResiduos);
    }

    public function show($id)
    {
        return response()->json(DetalleSub::find($id));
    }

    public function update(Request $request, $id)
    {
        $detalleResiduo = DetalleSub::findOrFail($id);
        $detalleResiduo->update($request->all());
        return response()->json($detalleResiduo);
    }

    public function destroy(Request $request, $id)
    {
        $residuo = DetalleSub::findOrFail($id);
        CodigoBasileaSub::where('id_detalle_sub', $id)->where('id_codigo_basilea', $request->idAcopio)->first()->delete();
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
