<?php

namespace App\Http\Controllers;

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
            // Verificar si se encontró el usuario y si la contraseña coincide
            if ($user && sha1($credentials['password']) == $user->clave && $user->estado == 1) {
                return response()->json([
                    'usuario_id' => $user->id,
                    'usuario' => $user->usuario,
                    'nombre' => $user->nombre,
                    'rol' => 1,
                    'lat' => $user->plantaRelacion->lat,
                    'lon' => $user->plantaRelacion->lon,
                ], 200);
            } else {
                return response()->json(500);
            }
        } catch (\Throwable $th) {
            return response()->json($th);
        }
    }
}
