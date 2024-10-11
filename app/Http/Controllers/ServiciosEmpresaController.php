<?php

namespace App\Http\Controllers;

use App\Models\ServicioEmpresa;
use Illuminate\Http\Request;

class ServiciosEmpresaController extends Controller
{
    public function index()
    {
        return view('modules.procesos.servicios');
    }

    public function getAll()
    {
        return response()->json(ServicioEmpresa::all());
    }

    public function store(Request $request)
    {
        // Guardar el usuario
        $usuario = ServicioEmpresa::create($request->all());
        return response()->json($usuario);
    }

    public function show($id)
    {
        $sucursal = ServicioEmpresa::find($id);
        return response()->json($sucursal);
    }

    public function update(Request $request)
    {
        $usuario = ServicioEmpresa::findOrFail($request->id_almacen);

        $usuario->update($request->all());

        return response()->json($usuario);
    }

    public function destroy($id)
    {
        $sucursal = ServicioEmpresa::findOrFail($id);
        $sucursal->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
