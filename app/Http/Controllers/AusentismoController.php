<?php

namespace App\Http\Controllers;

use App\Models\Ausentismo;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Planta;
use App\Models\Sede;
use App\Models\TipoAusentismo;
use Illuminate\Http\Request;

class AusentismoController extends Controller
{
    public function index()
    {
        $empresas = EmpresaGlobal::all();
        $empleados = Empleado::all();
        $cargos = Cargo::all();
        $sedes = Planta::all();
        $tipos = TipoAusentismo::all();
        return view('modules.asistencia.ausencia', compact('empresas', 'empleados', 'cargos', 'sedes', 'tipos'));
    }

    public function getAll()
    {
        return response()->json(Ausentismo::all());
    }

    public function get($id)
    {
        return response()->json(Ausentismo::find($id));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'colaborador' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'sede' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'numero_dias' => 'required|integer',
            'fecha_termino' => 'required|date',
            'detalle' => 'nullable|string',
        ]);

        Ausentismo::create($validated);

        return response()->json(['message' => 'Ausentismo guardado correctamente']);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'colaborador' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'sede' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'numero_dias' => 'required|integer',
            'fecha_termino' => 'required|date',
            'detalle' => 'nullable|string',
        ]);

        $ausentismo = Ausentismo::findOrFail($id);
        $ausentismo->update($validated);

        return response()->json(['message' => 'Ausentismo actualizado correctamente']);
    }

    public function delete($id)
    {
        $residuo = Ausentismo::findOrFail($id);
        $residuo->delete();
    }
}
