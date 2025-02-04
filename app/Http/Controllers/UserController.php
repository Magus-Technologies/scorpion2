<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Usuario;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function auth(Request $request)
    {
        $credentials = $request->validate([
            'usuario' => ['required'],
            'password' => ['required'],
        ]);

        try {
            $user = Usuario::with('plantaRelacion')->where('usuario', $credentials['usuario'])->first();

            if (!$user) {
                return response()->json(['message' => 'Usuario no encontrado'], 404);
            }

            if (sha1($credentials['password']) != $user->clave) {
                return response()->json(['message' => 'Contraseña incorrecta'], 401);
            }

            if ($user->estado != 1) {
                return response()->json(['message' => 'Usuario inactivo'], 403);
            }

            $empleado = Empleado::where('nombre_completo', $user->nombre)->first();

            return response()->json([
                'usuario_id' => $user->id,
                'usuario' => $user->usuario,
                'nombre' => $user->nombre,
                'rol' => 1,
                'lat' => $user->plantaRelacion->lat,
                'lon' => $user->plantaRelacion->lon,
                'sede' => $empleado->sede,
                'cargo' => $empleado->cargo,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Error del servidor', 'error' => $th->getMessage()], 500);
        }
    }
}
