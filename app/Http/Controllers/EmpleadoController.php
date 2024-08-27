<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Empleado;
use App\Models\GradoInstruccion;
use App\Models\TallaRopa;
use App\Models\TallaZapato;
use App\Models\TipoSangre;
use Illuminate\Http\Request;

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

        return view('modules.empleado', compact('tiposSangre', 'grados', 'tallasRopa', 'tallasZapato', 'departamentos'));
    }

    public function show()
    {
        $empleados = Empleado::all();
        return response()->json($empleados);
    }

    // Guardar un nuevo empleado
    public function store(Request $request)
    {
        // Validación de datos del formulario
        $request->validate([
            'dni' => 'required|string|max:15',
            'nombre_completo' => 'required|string|max:255',
            'status' => 'required|string|max:10',
            'operacion' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'edad' => 'required|integer|min:0',
            'sexo' => 'required|string|max:10',
            'grupo_sanguineo' => 'required|string|max:5',
            'estado_civil' => 'required|string|max:20',
            'numero_dependientes' => 'nullable|integer|min:0',
            'documento_estado_civil' => 'nullable|string|max:100',
            'cargo' => 'required|string|max:100',
            'jornada' => 'required|string|max:50',
            'asignacion_familiar' => 'nullable|string|max:100',
            'tipo_contrato' => 'required|string|max:20',
            'fecha_ingreso' => 'required|date',
            'fecha_fin_contrato' => 'nullable|date',
            'anios_servicio' => 'nullable|integer|min:0',
            'pensiones' => 'nullable|string|max:100',
            'personal_confianza' => 'nullable|string|max:100',
            'sanciones' => 'nullable|string|max:100',
            'motivo_cese' => 'nullable|string|max:100',
            'observaciones_cese' => 'nullable|string|max:255',
            'grado_instruccion' => 'nullable|string|max:100',
            'institucion' => 'nullable|string|max:255',
            'colegiatura_registro' => 'nullable|string|max:100',
            'profesion' => 'nullable|string|max:100',
            'situacion_salud_dx' => 'nullable|string|max:255',
            'enfermedades_trabajador' => 'nullable|string|max:255',
            'atencion_salud' => 'nullable|string|max:255',
            'centro_salud_adscrito' => 'nullable|string|max:255',
            'condicion_vivienda' => 'nullable|string|max:100',
            'material_vivienda' => 'nullable|string|max:100',
            'habitaciones_vivienda' => 'nullable|integer|min:0',
            'dormitorios' => 'nullable|integer|min:0',
            'ambientes' => 'nullable|integer|min:0',
            'servicios' => 'nullable|string|max:255',
            'overol' => 'nullable|string|max:100',
            'polo_casaca' => 'nullable|string|max:100',
            'zapato' => 'nullable|string|max:100',
            'lugar_nacimiento' => 'nullable|string|max:255',
            'direccion_actual' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'distrito' => 'nullable|string|max:100',
            'referencia' => 'nullable|string|max:255',
            'ubicacion_google_maps' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'contacto_emergencia' => 'nullable|string|max:255',
            'contacto_parentesco' => 'nullable|string|max:255',
            'parentesco' => 'nullable|string|max:100',
        ]);

        // Crear un nuevo empleado
        $empleado = new Empleado($request->all());
        $empleado->save();

        return redirect()->route('empleados.index')->with('success', 'Empleado creado exitosamente.');
    }

    public function edit($id)
    {
        $empleado = Empleado::findOrFail($id);
        return response()->json($empleado);
    }

    // Actualizar los datos del empleado
    public function update(Request $request)
    {
        $empleado = Empleado::findOrFail($request->id);
        $empleado->update($request->all());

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
}
