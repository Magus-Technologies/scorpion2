<?php

namespace App\Http\Controllers;

use App\Models\Organizacion;
use Illuminate\Http\Request;

class EstructuraController extends Controller
{
    public function index()
    {
        $organizaciones = Organizacion::with('empresas.plantas.areas')->get();
        return view('modules.estructura.estructura-organizacional', compact('organizaciones'));
    }
}
