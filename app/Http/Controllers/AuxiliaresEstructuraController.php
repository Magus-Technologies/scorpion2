<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuxiliaresEstructuraController extends Controller
{
    public function index()
    {
        return view('modules.estructura.auxiliares');
    }
}
