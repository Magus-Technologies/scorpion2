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

        $user = Usuario::where('usuario', $credentials['usuario'])->first();
        // Verificar si se encontró el usuario y si la contraseña coincide
        if ($user && $credentials['password'] == $user->clave && $user->estado == 1) {
            return response()->json([
                'usuario_id' => $user->id,
                'usuario' => $user->usuario,
                'nombre' => $user->nombre,
                'rol' => $user->rol
            ], 200);
        } else {
            return response()->json(500);
        }
    }
}
