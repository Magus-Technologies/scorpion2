<?php

namespace App\Http\Controllers;

use App\Models\UbicacionGeografica;
use Illuminate\Http\Request;

class UbicacionGreograficaController extends Controller
{
    public function index()
    {
        return view('modules.estructura.ubicacion-geografica');
    }

    public function showAll()
    {
        return response()->json(UbicacionGeografica::all());
    }
}
