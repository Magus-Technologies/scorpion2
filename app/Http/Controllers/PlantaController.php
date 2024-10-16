<?php

namespace App\Http\Controllers;

use App\Models\ActividadEconomica;
use App\Models\Cargo;
use App\Models\Departamento;
use App\Models\Distrito;
use App\Models\Planta;
use App\Models\Provincia;
use App\Models\SectorSubsector;
use App\Models\TipoPlanta;
use Illuminate\Http\Request;

class PlantaController extends Controller
{
    public function index($id)
    {
        $tiposPlanta = TipoPlanta::all();
        $departamentos = Departamento::all();
        $sectores = SectorSubsector::all();
        $cargos = Cargo::all();
        $actividades = ActividadEconomica::all();
        return view('modules.estructura.planta', compact('id', 'tiposPlanta', 'departamentos', 'sectores', 'cargos', 'actividades'));
    }

    public function store(Request $request)
    {
        Planta::create($request->all());
        return redirect()->route('empresa.index')->with('success', 'Empresa creada con éxito.');
    }

    public function getAll(Request $request)
    {
        return response()->json(Planta::with(['departamento', 'provincia', 'distrito'])->where('id_empresa', $request->id)->get());
    }

    public function show($id)
    {
        return response()->json(Planta::find($id));
    }

    public function update(Request $request, $id)
    {
        $planta = Planta::findOrFail($id);
        $planta->update($request->all());
        return response()->json($planta);
    }

    public function destroy($id)
    {
        $planta = Planta::findOrFail($id);
        $planta->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function ubigeoCod(Request $request)
    {
        $distrito = Distrito::find($request->dis)->dis_codigo;
        $provincia = Provincia::find($request->prov)->pro_cod;
        return response()->json($provincia . $distrito);
    }

    public function cambiarPlanta(Request $request)
    {
        // Valida el ID de la planta
        $request->validate([
            'planta_id' => 'required|exists:planta,id',
        ]);

        // Cambia la sesión
        session(['id_planta' => $request->planta_id]);

        // Retorna una respuesta
        return response()->json(['success' => true]);
    }
}
