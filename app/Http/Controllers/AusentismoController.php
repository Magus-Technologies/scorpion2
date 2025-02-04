<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Ausentismo;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Planta;
use App\Models\TipoAsistencia;
use App\Models\TipoAusentismo;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AusentismoController extends Controller
{
    public function index()
    {
        $empresas = EmpresaGlobal::all();
        $empleados = Empleado::all();
        $cargos = Cargo::all();
        $sedes = Planta::all();
        $tipos = TipoAsistencia::where('es_ausentismo', 1)->get();
        return view('modules.asistencia.ausencia', compact('empresas', 'empleados', 'cargos', 'sedes', 'tipos'));
    }

    public function getAll()
    {
        return response()->json(Ausentismo::all());
    }

    public function get($id)
    {
        return response()->json(Ausentismo::find($id));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'colaborador' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'sede' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'numero_dias' => 'required|integer',
            'fecha_termino' => 'required|date',
            'detalle' => 'nullable|string',
        ]);

        Ausentismo::create($validated);

        return response()->json(['message' => 'Ausentismo guardado correctamente']);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'colaborador' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'sede' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'numero_dias' => 'required|integer',
            'fecha_termino' => 'required|date',
            'detalle' => 'nullable|string',
        ]);

        $ausentismo = Ausentismo::findOrFail($id);
        $ausentismo->update($validated);

        return response()->json(['message' => 'Ausentismo actualizado correctamente']);
    }

    public function delete($id)
    {
        $residuo = Ausentismo::findOrFail($id);
        $residuo->estado = 0;
        $residuo->save();
    }

    public function aprobar($id)
    {
        $ausentismo = Ausentismo::findOrFail($id);
        $ausentismo->estado = 2;
        $ausentismo->save();

        Asistencia::create([

        ]);
    }

    public function getDatosEmpleado(Request $request)
    {
        $empleado = Empleado::where('nombre_completo', $request->nombre)->first();
        return response()->json($empleado);
    }

    public function generarPDF($id)
    {
        $logoPath = public_path('images/scorpion.png');
        $logoPath = base64_encode(file_get_contents($logoPath));
        // Datos opcionales que puedes pasar a la vista
        $data['datos'] = Ausentismo::find($id);
        $data['logo'] = 'data:image/png;base64,' . $logoPath;
        $pdf = Pdf::loadView('template.hojamovimiento', $data);
        return $pdf->stream('movimiento_personal.pdf');
    }

    public function list()
    {
        $ausentismos = TipoAsistencia::where('es_ausentismo', 1)->get();
        return response()->json($ausentismos);
    }
}
