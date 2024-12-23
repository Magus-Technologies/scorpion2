<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MisAsistenciasController extends Controller
{
    public function index()
    {
        return view('modules.asistencia.mis_asistencias');
    }
}
