<?php

namespace App\Http\Controllers;

use App\Models\Contenedor;
use App\Models\DetalleResiduo;
use App\Models\Material;
use App\Models\Medida;
use App\Models\PuntoAcopio;
use App\Models\PuntoAcopioResiduo;
use App\Models\TipoResiduo;
use Illuminate\Http\Request;

class DetalleResiduoController extends Controller
{
    public function get()
    {
        $contenedor = Contenedor::all();
        $medida = Medida::all();
        $material = Material::all();
        $tipoResiduo = TipoResiduo::all();

        return response()->json(compact('contenedor', 'medida', 'material', 'tipoResiduo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tipo_residuo' => 'required|integer',
            'id_contendor' => 'required|integer',
            'id_material' => 'required|integer',
            'cantidad' => 'required|numeric',
            'capacidad' => 'required|numeric',
            'id_medida' => 'required|integer',
            'punto_acopio_id' => 'required|integer',
            'contenedores' => 'required|string',
            'tapa' =>'required|string',
            'pintura' => 'required|string',
            'rotulacion' => 'required|string',
        ]);

        $detalle = DetalleResiduo::create([
            'id_tipo_residuo' => $validated['id_tipo_residuo'],
            'id_contendor' => $validated['id_contendor'],
            'id_material' => $validated['id_material'],
            'cantidad' => $validated['cantidad'],
            'capacidad' => $validated['capacidad'],
            'id_medida' => $validated['id_medida'],
            'contenedores' => $validated['contenedores'],
            'tapa' => $validated['tapa'],
            'pintura' => $validated['pintura'],
            'rotulacion' => $validated['rotulacion'],
        ]);

        $puntoAcopioId = $validated['punto_acopio_id'];
        $puntoAcopio = PuntoAcopio::findOrFail($puntoAcopioId);
        $puntoAcopio->detallesResiduos()->attach($detalle->id);

        return response()->json([
            'detalle' => $detalle,
            'punto_acopio' => $puntoAcopio,
        ]);
    }

    public function getAll(Request $request)
    {
        if ($request->codigo) {
            $puntoAcopio = PuntoAcopio::where('codigo', $request->codigo)->first();
        } else {
            $puntoAcopio = PuntoAcopio::findOrFail($request->id);
        }

        $detallesResiduos = $puntoAcopio->detallesResiduos()
            ->with('contenedor', 'material', 'medida', 'tipoResiduo')
            ->get();

        return response()->json($detallesResiduos);
    }

    public function show($id)
    {
        return response()->json(DetalleResiduo::find($id));
    }

    public function update(Request $request, $id)
    {
        $detalleResiduo = DetalleResiduo::findOrFail($id);
        $detalleResiduo->update($request->all());
        return response()->json($detalleResiduo);
    }

    public function destroy(Request $request, $id)
    {
        $residuo = DetalleResiduo::findOrFail($id);
        PuntoAcopioResiduo::where('id_detalle_residuo', $id)->where('id_punto_acopio', $request->idAcopio)->first()->delete();
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function getCondicion(Request $request)
    {
        return response()->json(DetalleResiduo::find($request->id));
    }

    public function updateCondicion(Request $request)
    {
        $detalleResiduo = DetalleResiduo::findOrFail($request->id);
        $detalleResiduo->update($request->all());
        return response()->json($detalleResiduo);
    }
}
