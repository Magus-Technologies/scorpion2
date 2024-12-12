<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AsistenciaDetalleController extends Controller
{
    public function index($id)
    {
        return view('modules.asistencia.detalle');
    }
}
