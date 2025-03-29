<?php

namespace App\Http\Controllers;

use App\Models\AreaEmpresa;
use App\Models\Planta;
use Illuminate\Http\Request;

class RecoleccionController extends Controller
{
    public function index()
    {
        return view('modules.recoleccion-residuos.recoleccion');
    }

    public function getPrograma()
    {
        $areas = AreaEmpresa::all();
        $plantas = Planta::all();
        return view('modules.recoleccion-residuos.programa', compact('plantas', 'areas'));
    }
}
