<?php

namespace App\Http\View\Composers;

use App\Models\Modulos;
use App\Models\ModulosUsuario;
use Illuminate\View\View;
use Auth;

class SidebarComposer
{
    public function compose(View $view)
    {
        // Obtener módulos según el rol del usuario
        $modulos = $this->getModulosByRole(session('usuario_id'));

        // Compartir los módulos con la vista
        $view->with('modulos', $modulos);
    }

    private function getModulosByRole($id)
    {
        $modulos = Modulos::all();
        if(session('id_rol') !== 1){
            $modulos = ModulosUsuario::where('id_usuario', $id)
                ->where('estado', 1)
                ->with('modulo')
                ->get()
                ->pluck('modulo');
        }
        $modulosAgrupados = [];
        foreach ($modulos as $modulo) {
            if(isset($modulo->title)){
                $modulosAgrupados[$modulo->tipo][$modulo->sub_tipo][] = $modulo;
            }
        }
        return $modulosAgrupados;
    }
}
