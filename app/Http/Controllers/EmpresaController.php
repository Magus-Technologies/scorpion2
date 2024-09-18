<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cargo;
use App\Models\Departamento;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\GradoInstruccion;
use App\Models\MotivosCese;
use App\Models\Sede;
use App\Models\ServiciosBasico;
use App\Models\TallaRopa;
use App\Models\TallaZapato;
use App\Models\TipoSangre;
use Illuminate\Support\Facades\Storage;

class EmpresaController extends Controller
{
    // Listar empleados
    public function index()
    {
        return view('modules.empresa');
    }

    public function show()
    {
        $empleados = Empleado::all();
        return response()->json([]);
    }

    // Guardar un nuevo empleado
    public function store(Request $request)
    {

        EmpresaGlobal::create($request->all());

        return redirect()->route('empresa.index')->with('success', 'Empresa creada con éxito.');
    }
}
