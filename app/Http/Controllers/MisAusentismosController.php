<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Planta;
use App\Models\TipoAusentismo;
use Illuminate\Http\Request;

class MisAusentismosController extends Controller
{
    public function index()
    {
        $empresas = EmpresaGlobal::all();
        $empleados = Empleado::all();
        $cargos = Cargo::all();
        $sedes = Planta::all();
        $tipos = TipoAusentismo::all();
        return view('modules.asistencia.mis_ausentismos', compact('empresas', 'empleados', 'cargos', 'sedes', 'tipos'));
    }
}
