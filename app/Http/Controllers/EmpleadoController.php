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
use App\Models\HrCostoLaboral;
use App\Models\HrEmpleadoLaboral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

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

        // Guardar datos de costo laboral si existen
        if ($request->filled('sueldo_basico') || $request->filled('asignacion_familiar_monto')) {
            HrCostoLaboral::create([
                'empleado_id' => $empleado->id,
                'sueldo_basico' => $request->sueldo_basico ?? 0,
                'asignacion_familiar_monto' => $request->asignacion_familiar_monto ?? 0,
                'banco_sueldo' => $request->banco_sueldo ?? 'BCP',
                'cta_sueldo' => $request->cta_sueldo,
                'banco_cts' => $request->banco_cts ?? 'BCP',
                'cuenta_cts' => $request->cuenta_cts,
                'total_sueldos' => $request->total_sueldos ?? 0,
                'total_movilidad' => $request->total_movilidad ?? 0,
                'inicio_contrato' => $request->inicio_contrato,
                'fin_contrato' => $request->fin_contrato,
                'tiempo_contrato' => $request->tiempo_contrato,
                'afp_comision' => $request->afp_comision ?? 0,
                'meses_trabajo' => $request->meses_trabajo ?? 0,
                'seguro_afp' => $request->seguro_afp ?? 0,
                'onp_porcentaje' => $request->onp_porcentaje ?? 0,
                'observacion' => $request->observacion,
            ]);
        }

        // Guardar datos de empleado laboral si existen
        if ($request->filled('essalud_mensual') || $request->filled('sexto_gratificacion')) {
            HrEmpleadoLaboral::create([
                'empleado_id' => $empleado->id,
                'essalud_mensual' => $request->essalud_mensual ?? 0,
                'sexto_gratificacion' => $request->sexto_gratificacion ?? 0,
                'cts_mensual' => $request->cts_mensual ?? 0,
                'grati_julio' => $request->grati_julio ?? 0,
                'grati_diciembre' => $request->grati_diciembre ?? 0,
                'total_movilidad_costo' => $request->total_movilidad_costo ?? 0,
                'total_sueldo_beneficios' => $request->total_sueldo_beneficios ?? 0,
            ]);
        }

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

    public function getComisionAfp(Request $request)
    {
        $pensionNombre = $request->input('pension');
        $ano = $request->input('ano', date('Y'));
        $mes = $request->input('mes', date('m'));

        try {
            // Log para debug
            \Log::info('Buscando comisión para:', [
                'pension' => $pensionNombre,
                'ano' => $ano,
                'mes' => $mes
            ]);

            // Buscar la pensión por nombre (coincidencia exacta)
            $pension = DB::table('pension')
                ->where('nombre', strtoupper($pensionNombre))
                ->where('estado', 1)
                ->first();

            if (!$pension) {
                // Intentar búsqueda flexible si no encuentra exacta
                $pension = DB::table('pension')
                    ->where('nombre', 'LIKE', '%' . strtoupper($pensionNombre) . '%')
                    ->where('estado', 1)
                    ->first();
            }

            if (!$pension) {
                return response()->json([
                    'success' => false,
                    'comision' => 0.00,
                    'message' => 'Pensión no encontrada. Disponibles: AFP, ONP'
                ]);
            }

            \Log::info('Pensión encontrada:', ['pension_id' => $pension->id, 'pension_nombre' => $pension->nombre]);

            // Buscar la plantilla de comisiones activa para esa AFP/ONP en el período
            $plantilla = DB::table('plantillas_aportes_trabajador')
                ->where('afp_id', $pension->id)
                ->where('anio', $ano)
                ->where('mes', $mes)
                ->where('activo', 1)
                ->first();

            \Log::info('Plantilla encontrada:', $plantilla ? ['found' => true] : ['found' => false]);

            if (!$plantilla) {
                // Buscar plantillas disponibles para debug
                $plantillasDisponibles = DB::table('plantillas_aportes_trabajador')
                    ->where('activo', 1)
                    ->get(['anio', 'mes', 'afp_id']);
                
                return response()->json([
                    'success' => false,
                    'comision' => 0.00,
                    'message' => 'No hay plantilla de comisiones configurada para ' . $pensionNombre . ' en ' . $mes . '/' . $ano,
                    'plantillas_disponibles' => $plantillasDisponibles
                ]);
            }

            // Calcular comisión total (flujo + mixta + seguro)
            $comisionTotal = $plantilla->comision_flujo + $plantilla->comision_mixta + $plantilla->seguro_vida;

            return response()->json([
                'success' => true,
                'comision' => $comisionTotal,
                'detalles' => [
                    'pension_id' => $pension->id,
                    'comision_flujo' => $plantilla->comision_flujo,
                    'comision_mixta' => $plantilla->comision_mixta,
                    'seguro_vida' => $plantilla->seguro_vida,
                    'total_calculado' => $comisionTotal
                ],
                'message' => 'Comisión obtenida correctamente para ' . $pension->nombre
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en getComisionAfp:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'comision' => 0.00,
                'message' => 'Error al obtener comisión: ' . $e->getMessage()
            ]);
        }
    }

    public function getAsignacionFamiliar(Request $request)
    {
        $ano = $request->input('ano', date('Y'));
        $mes = $request->input('mes', date('m'));

        try {
            // Log para debug
            \Log::info('Buscando asignación familiar para:', [
                'ano' => $ano,
                'mes' => $mes
            ]);

            // Buscar la plantilla de asignación familiar activa para el período
            $plantilla = DB::table('plantillas_aportes_empleador as pae')
                ->join('tipos_aportes_empleador as tae', 'pae.tipo_aporte_id', '=', 'tae.id')
                ->where('tae.codigo', 'ASIG_FAM')
                ->where('pae.anio', $ano)
                ->where('pae.mes', $mes)
                ->where('pae.activo', 1)
                ->select([
                    'pae.monto_fijo',
                    'pae.tasa_porcentaje',
                    'tae.es_porcentaje',
                    'tae.nombre'
                ])
                ->first();

            if (!$plantilla) {
                // Buscar en los datos base de tipos_aportes_empleador si no hay plantilla específica
                $tipoAporte = DB::table('tipos_aportes_empleador')
                    ->where('codigo', 'ASIG_FAM')
                    ->where('activo', 1)
                    ->first();

                if (!$tipoAporte) {
                    return response()->json([
                        'success' => false,
                        'monto' => 0.00,
                        'message' => 'Asignación Familiar no configurada'
                    ]);
                }

                // Usar datos base si no hay plantilla específica para el período
                $monto = $tipoAporte->es_porcentaje ? $tipoAporte->tasa_porcentaje : $tipoAporte->monto_fijo;
                
                return response()->json([
                    'success' => true,
                    'monto' => $monto,
                    'es_porcentaje' => $tipoAporte->es_porcentaje,
                    'message' => 'Usando configuración base de Asignación Familiar: S/ ' . number_format($monto, 2),
                    'fuente' => 'configuracion_base'
                ]);
            }

            // Usar datos de la plantilla específica del período
            $monto = $plantilla->es_porcentaje ? $plantilla->tasa_porcentaje : $plantilla->monto_fijo;

            return response()->json([
                'success' => true,
                'monto' => $monto,
                'es_porcentaje' => $plantilla->es_porcentaje,
                'message' => 'Asignación Familiar obtenida correctamente: S/ ' . number_format($monto, 2),
                'fuente' => 'plantilla_periodo',
                'detalles' => [
                    'nombre' => $plantilla->nombre,
                    'monto_fijo' => $plantilla->monto_fijo,
                    'tasa_porcentaje' => $plantilla->tasa_porcentaje
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en getAsignacionFamiliar:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'monto' => 0.00,
                'message' => 'Error al obtener Asignación Familiar: ' . $e->getMessage()
            ]);
        }
    }
}
