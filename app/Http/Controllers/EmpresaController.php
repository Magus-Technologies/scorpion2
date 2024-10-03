<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Organizacion;

class EmpresaController extends Controller
{
    // Listar empleados
    public function index()
    {
        return view('modules.estructura.empresa');
    }

    public function getAll(Request $request)
    {
        $empresas = EmpresaGlobal::where('id_organizacion', $request->id)->get();
        return response()->json($empresas);
    }

    public function show($id)
    {
        return response()->json(EmpresaGlobal::find($id));
    }

    // Guardar un nuevo empleado
    public function store(Request $request)
    {

        EmpresaGlobal::create($request->all());

        return redirect()->route('empresa.index')->with('success', 'Empresa creada con éxito.');
    }

    public function update(Request $request, $id)
    {
        $puntoAcopio = EmpresaGlobal::findOrFail($id);

        $puntoAcopio->update($request->all());

        return response()->json($puntoAcopio);
    }

    public function destroy($id)
    {
        $puntoAcopio = EmpresaGlobal::findOrFail($id);
        $puntoAcopio->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
