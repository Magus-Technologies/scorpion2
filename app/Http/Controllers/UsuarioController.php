<?php

namespace App\Http\Controllers;

use App\Models\Modulos;
use App\Models\ModulosUsuario;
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
        $modulosUser = Modulos::all();
        return view('modules.accesos.usuarios', compact('roles', 'sedes', 'modulosUser'));
    }

    public function getAll(Request $request)
    {
        $query = Usuario::with(['rol', 'planta']);

        // Filtro por planta
        if ($request->has('planta') && $request->planta) {
            $query->where('planta', $request->planta);
        }

        // Filtro por rol
        if ($request->has('id_rol') && $request->id_rol) {
            $query->where('id_rol', $request->id_rol);
        }

        return response()->json($query->get());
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
        $usuario->id_empleado = $request->id_empleado;
        // Guardar el registro en la base de datos
        $usuario->save();

        if ($request->has('modulos')) {
            $modulos = json_decode($request->input('modulosData'), true); // Decodificar el JSON

            foreach ($modulos as $modulo) {
                ModulosUsuario::updateOrCreate(
                    [
                        'id_modulo' => $modulo['id'],
                        'id_usuario' => $usuario->id,
                    ],
                    [
                        'estado' => $modulo['estado'],
                    ]
                );
            }
        }


        return response()->json($usuario);
    }

    public function show($id)
    {
        $usuario = Usuario::find($id);
        $modulos = ModulosUsuario::where('id_usuario', $id)->get();
        return response()->json(['success' => true, 'usuario' => $usuario, 'modulos' => $modulos]);
    }

    public function update(Request $request)
    {
        $usuario = Usuario::findOrFail($request->id_almacen);

        $usuario->usuario = $request->usuario;
        if ($request->clave) {
            $usuario->clave = sha1($request->clave);
        }
        $usuario->nombre = $request->nombre;
        $usuario->id_rol = $request->rol;
        $usuario->correo = $request->correo;
        $usuario->celular = $request->celular;
        $usuario->planta = $request->planta;
        $usuario->id_empleado = $request->id_empleado;

        $usuario->save();

        if ($request->has('modulos')) {
            $modulos = json_decode($request->input('modulosData'), true); // Decodificar el JSON

            foreach ($modulos as $modulo) {
                ModulosUsuario::updateOrCreate(
                    [
                        'id_modulo' => $modulo['id'],
                        'id_usuario' => $usuario->id,
                    ],
                    [
                        'estado' => $modulo['estado'],
                    ]
                );
            }
        }
        return response()->json($usuario);
    }

    public function destroy($id)
    {
        $sucursal = Usuario::findOrFail($id);
        $sucursal->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
