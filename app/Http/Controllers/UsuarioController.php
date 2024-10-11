<?php

namespace App\Http\Controllers;

use App\Models\Planta;
use App\Models\Rol;
use App\Models\Sede;
use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $roles = Rol::all();
        $sedes = Planta::all();
        return view('modules.accesos.usuarios', compact('roles', 'sedes'));
    }

    public function getAll()
    {
        return response()->json(Usuario::with(['rol', 'planta'])->get());
    }

    public function store(Request $request)
    {
        // Guardar el usuario
        $usuario = new Usuario();
        $usuario->usuario = $request->usuario;
        $usuario->clave = sha1($request->clave); // Clave encriptada con SHA1
        $usuario->nombre = $request->nombre;
        $usuario->id_rol = $request->rol;
        $usuario->correo = $request->correo;
        $usuario->celular = $request->celular;
        $usuario->planta = $request->planta;

        // Guardar el registro en la base de datos
        $usuario->save();
        return response()->json($usuario);
    }

    public function show($id)
    {
        $sucursal = Usuario::find($id);
        return response()->json($sucursal);
    }

    public function update(Request $request)
    {
        $usuario = Usuario::findOrFail($request->id_almacen);

        $usuario->usuario = $request->usuario;
        if (!$request->clave) {
            $usuario->clave = sha1($request->clave);
        }
        $usuario->nombre = $request->nombre;
        $usuario->id_rol = $request->rol;
        $usuario->correo = $request->correo;
        $usuario->celular = $request->celular;
        $usuario->planta = $request->planta;

        $usuario->save();

        return response()->json($usuario);
    }

    public function destroy($id)
    {
        $sucursal = Usuario::findOrFail($id);
        $sucursal->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
