<?php

namespace App\Http\Controllers;

use App\Models\Controles;
use App\Models\Peligro;
use App\Models\PeligroRiesgo;
use App\Models\Riesgo;
use Illuminate\Http\Request;

class PeligroController extends Controller
{
    public function index()
    {
        $riesgos = Riesgo::all();
        $administrativos = Controles::where('jerarquia', 'ADMINISTRATIVOS')->get();
        $eliminaciones = Controles::where('jerarquia', 'ELIMINACIÓN')->get();
        $epps = Controles::where('jerarquia', 'EPPs')->get();
        $sustituciones = Controles::where('jerarquia', 'SUSTITUCION')->get();
        $ingenierias = Controles::where('jerarquia', 'INGENIERIA')->get();
        return view('modules.orden-trabajo.peligros', compact('riesgos', 'administrativos', 'eliminaciones', 'epps', 'sustituciones', 'ingenierias'));
    }

    public function getAll()
    {
        $data = Peligro::all();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        Peligro::create($request->all());
    }

    public function getOne(Request $request)
    {
        $data = Peligro::find($request->id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $controles = Peligro::find($request->idModel);

        if (!$controles) {
            return response()->json(['error' => 'El control no fue encontrado', 'id' => $request->idModel], 404);
        }

        $controles->update($request->all());
        return response()->json($controles);
    }
    public function destroy(Request $request)
    {
        $residuo = Peligro::findOrFail($request->id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function getOneRiesgo(Request $request)
    {
        return response()->json(PeligroRiesgo::with(['peligro', 'riesgo', 'controlEliminacion', 'controlSustitucion', 'controlIngenieria', 'controlAdministrativo', 'controlEpp'])->where('id_peligro', $request->id)->get());
    }

    public function updateControl(Request $request, $id)
    {
        $riesgoControl = PeligroRiesgo::findOrFail($id);
        $riesgoControl->update($request->all());
        return response()->json($riesgoControl);
    }


    public function storeControl(Request $request)
    {
        $riegoControl = PeligroRiesgo::create($request->all());
        return response()->json($riegoControl);
    }

    public function detalleControl($id)
    {
        $riegoControl = PeligroRiesgo::find($id);
        return response()->json($riegoControl);
    }

    public function deleteControl($id)
    {
        $puntoAcopio = PeligroRiesgo::findOrFail($id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
