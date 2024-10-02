<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecoleccionController extends Controller
{
    public function index()
    {
        return view('modules.recoleccion-residuos.recoleccion');
    }
}
