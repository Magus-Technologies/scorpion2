<?php

namespace App\Http\Controllers;

use App\Models\Modulos;
use App\Models\ModulosUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $modulos = Modulos::where('estado', 1)->get();
        if(session('id_rol') !== 1){
            $modulos = ModulosUsuario::where('id_usuario', session('usuario_id'))
                ->where('estado', 1)
                ->with('modulo')
                ->get()
                ->pluck('modulo');
        }
        $modulosAgrupados = [];
        foreach ($modulos as $modulo) {
            if(isset($modulo->title)){
                $modulosAgrupados[$modulo->title][] = $modulo;
            }
        }
        return view('dashboard', compact('modulosAgrupados'));
    }
}
