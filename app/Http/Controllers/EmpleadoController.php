<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\CondicionVivienda;
use App\Models\Departamento;
use App\Models\Empleado;
use App\Models\Empleador;
use App\Models\Empresa;
use App\Models\EmpresaGlobal;
use App\Models\Estadocivil;
use App\Models\GradoInstruccion;
use App\Models\Jornada;
use App\Models\MotivosCese;
use App\Models\Organizacion;
use App\Models\Parentesco;
use App\Models\Pension;
use App\Models\Planta;
use App\Models\Sede;
use App\Models\ServiciosBasico;
use App\Models\TallaRopa;
use App\Models\TallaZapato;
use App\Models\TipoSangre;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmpleadoController extends Controller
{
    // Listar empleados
    public function index()
    {

        $tiposSangre = TipoSangre::all();
        $grados = GradoInstruccion::all();
        $tallasRopa = TallaRopa::all();
        $tallasZapato = TallaZapato::all();
        $departamentos = Departamento::all();
        $empresas = EmpresaGlobal::all();
        $sedes = Sede::all();
        $empleadores = Empleador::all();
        $cargos = Cargo::all();
        $motivosCese = MotivosCese::all();
        $serviciosBasico = ServiciosBasico::all();
        $condicionesVivienda = CondicionVivienda::all();
        $parentescos = Parentesco::all();
        $estadosCivil = Estadocivil::all();
        $jornadas = Jornada::all();
        $pensiones = Pension::all();
        $ogarnizaciones = Organizacion::all();
        return view('modules.estructura.empleado', compact('tiposSangre', 'grados', 'tallasRopa', 'tallasZapato', 'departamentos', 'empresas', 'sedes', 'empleadores', 'cargos', 'motivosCese', 'serviciosBasico', 'condicionesVivienda', 'parentescos', 'estadosCivil', 'jornadas', 'pensiones', 'ogarnizaciones'));
    }

    public function show()
    {
        $empleados = Empleado::all();
        return response()->json($empleados);
    }

    // Guardar un nuevo empleado
    public function store(Request $request)
    {
        // Crear un nuevo empleado
        $empleado = new Empleado($request->except(['pdf_document', 'image']));

        // Subir PDF
        if ($request->hasFile('pdf_document')) {
            $pdfPath = $request->file('pdf_document')->store('pdfs', 'custom_public');
            $empleado->pdf_document = $pdfPath;
        }
        // Subir imagen 
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'custom_public');
            $empleado->image = $imagePath;
        }

        $empleado->save();

        return redirect()->route('empleados.index')->with('success', 'Empleado creado exitosamente.');
    }

    public function edit($id)
    {
        $empleado = Empleado::findOrFail($id);
        return response()->json($empleado);
    }

    public function update(Request $request)
    {
        $empleado = Empleado::findOrFail($request->id);
        // Actualizar campos excepto los archivos
        $empleado->update($request->except(['pdf', 'image']));

        // Actualizar PDF si se carga uno nuevo
        if ($request->hasFile('pdf')) {
            // Eliminar el PDF anterior si existe
            if ($empleado->pdf) {
                Storage::delete('public/' . $empleado->pdf);
            }
            $pdfPath = $request->file('pdf')->store('pdfs', 'custom_public');
            $empleado->pdf_document = $pdfPath;
        }

        // Actualizar imagen si se carga una nueva
        if ($request->hasFile('image')) {
            // Eliminar la imagen anterior si existe
            if ($empleado->image) {
                Storage::delete('public/' . $empleado->image);
            }
            $imagePath = $request->file('image')->store('images', 'custom_public');
            $empleado->image = $imagePath;
        }

        $empleado->save();

        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado exitosamente.');
    }
    public function delete(Request $request)
    {
        $empresa = Empleado::find($request->id);

        if ($empresa) {
            $empresa->delete();
            return response()->json(['message' => 'Empresa eliminada con éxito']);
        }

        return response()->json(['error' => 'No se encontró la empresa'], 404);
    }

    public function buscarEmpleado(Request $request)
    {
        $query = $request->input('query');
        $empleados = Empleado::where('nombre_completo', 'LIKE', '%' . $query . '%')->get();
        foreach ($empleados as $empleado) {
            $planta = Planta::where('denominacion_planta', $empleado->sede)->first();
            $usuario = Usuario::where('nombre', $empleado->nombre_completo)->first();
            $empleado->existeusuario = false;
            if ($usuario) {
                $empleado->existeusuario = true;
            }
            $empleado->idPlanta = $planta->id;
        }

        return response()->json($empleados);
    }

    public function mostrarFotocheck($id)
    {
        $empleado = Empleado::findOrFail($id);
        return view('modules.empleados.fotocheck', compact('empleado'));
    }
}
