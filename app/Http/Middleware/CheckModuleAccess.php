<?php

namespace App\Http\Middleware;

use App\Models\ModulosUsuario;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $module): Response
    {
        if (session('id_rol') !== 1) {
            // Obtiene los módulos permitidos para el usuario
            $modulos = ModulosUsuario::where('id_usuario', session('usuario_id'))
                ->where('estado', 1)
                ->with('modulo')
                ->get()
                ->pluck('modulo.id'); // Asegúrate de que 'modulo' tenga un campo 'id'

            // Verifica si el módulo requerido está en la lista de módulos permitidos
            if (!$modulos->contains($module)) {
                // Si el módulo no está permitido, redirige o muestra un error
                return redirect()->route('unauthorized'); // Cambia esto a tu ruta de error
            }
        }
        return $next($request);
    }
}
