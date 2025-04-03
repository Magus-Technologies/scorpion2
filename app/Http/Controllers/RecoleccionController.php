<?php

namespace App\Http\Controllers;

use App\Models\AreaEmpresa;
use App\Models\CondicionContenedor;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Lugares;
use App\Models\Medida;
use App\Models\OrdenPuntosAcopio;
use App\Models\OrdenTrabajo;
use App\Models\Planta;
use App\Models\PuntoAcopio;
use App\Models\Recoleccion;
use App\Models\RecoleccionResiduo;
use App\Models\TipoResiduo;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;

class RecoleccionController extends Controller
{
    public function index()
    {
        $ordenes = OrdenTrabajo::all();
        $tipos = TipoResiduo::orderBy('nombre', 'asc')->get();
        return view('modules.recoleccion-residuos.recoleccion', compact('ordenes', 'tipos'));
    }

    public function getAll()
    {
        $recoleccion = Recoleccion::all();
        return response()->json($recoleccion);
    }

    public function getPrograma()
    {
        $areas = AreaEmpresa::all();
        $plantas = Planta::all();
        $empresas = EmpresaGlobal::all();
        return view('modules.recoleccion-residuos.programa', compact('plantas', 'areas', 'empresas'));
    }

    public function getAllAcopio(Request $request)
    {
        $query = Lugares::query(); // Se usa query() para construir la consulta

        if ($request->filled('empresa')) {
            $query->where('empresa', $request->empresa);
        }

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        if ($request->filled('planta')) {
            $query->where('planta', $request->planta);
        }

        $lugares = $query->get();

        // Obtener los IDs de los lugares encontrados
        $lugaresIds = $lugares->pluck('codigo')->toArray();

        // Filtrar PuntoAcopio basado en los lugares encontrados
        $puntosAcopio = PuntoAcopio::whereIn('codigo', $lugaresIds)->get();

        return response()->json($puntosAcopio);
    }

    public function generatePdf(Request $request)
    {
        $dompdf = new Dompdf();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // Si usas imágenes externas
        $dompdf->setOptions($options);

        // Obtener los filtros del request
        $empresa = $request->input('empresa');
        $planta = $request->input('planta');
        $area = $request->input('area');

        // Consultar los registros filtrados
        $query = Lugares::query(); // Se usa query() para construir la consulta

        if ($empresa) {
            $query->where('empresa', $empresa);
        }

        if ($area) {
            $query->where('area', $area);
        }

        if ($planta) {
            $query->where('planta', $planta);
        }

        $lugares = $query->get();

        // Obtener los IDs de los lugares encontrados
        $lugaresIds = $lugares->pluck('codigo')->toArray();

        // Filtrar PuntoAcopio basado en los lugares encontrados
        $puntosAcopio = PuntoAcopio::whereIn('codigo', $lugaresIds)->get();
        $data = [
            'acopios' => $puntosAcopio,
            'empresa' => $empresa,
            'area' => $area,
            'planta' => $planta,
        ];
        // Generar el PDF
        $html = view('reportes.acopio', $data)->render();
        $dompdf->loadHtml($html);

        // Configurar tamaño y orientación (A4 horizontal)
        $dompdf->setPaper('A4', 'landscape');

        // Renderizar PDF
        $dompdf->render();

        // Mostrar en el navegador SIN descargar
        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf');
    }

    public function getOrden(Request $request)
    {
        $orden = OrdenTrabajo::where('orden_numero', $request->codigo)->first();
        $lider = Empleado::find($orden->lider_activdad)->nombre_completo;
        $vehiculo = Vehiculo::find($orden->vehiculo_asignado)->placa ?? '-';
        $puntosAcopio = OrdenPuntosAcopio::where('id_orden', $orden->id)->get();
        $puntos = [];
        foreach ($puntosAcopio as $punto) {
            $puntos[] = PuntoAcopio::where('codigo', $punto->id_punto_acopio)->first();
        }
        $respuesta = [
            "orden" => $orden,
            "lider" => $lider,
            "vehiculo" => $vehiculo,
            "puntos" => $puntos
        ];
        return response()->json($respuesta);
    }

    public function create()
    {
        $ordenes = OrdenTrabajo::all();
        $tipos = TipoResiduo::orderBy('nombre', 'asc')->get();
        $condicionesContenedor = CondicionContenedor::all();
        $medidas = Medida::all();
        return view('modules.recoleccion-residuos.recoleccion-create', compact('ordenes', 'tipos', 'condicionesContenedor', 'medidas'));
    }

    public function getLugarRecoleccion(Request $request)
    {
        $data = Lugares::where('codigo', $request->id)->first();
        return response()->json($data);
    }

    public function updateLugarRecoleccion(Request $request)
    {
        // Buscar el lugar que se va a actualizar
        $controles = Lugares::find($request->codigoPunto);
        // Actualizar el lugar con los datos del formulario
        $controles->update([
            'techo' => $request->techo,
            'puerta' => $request->puerta,
            'rejas_cerco' => $request->rejas_cerco,
            'seguros' => $request->seguros,
            'rampa_base' => $request->rampa_base,
            'bandejas' => $request->bandejas,
            'panel_cartillas' => $request->panel_cartillas,
            'senalitica' => $request->senalitica,
            'iluminacion' => $request->iluminacion,
            'ventilacion' => $request->ventilacion,
            'obs' => $request->obs,
        ]);

        return response()->json(['success' => 'Lugar actualizado correctamente']);
    }

    public function store(Request $request)
    {
        // Crear la recolección
        $recoleccion = Recoleccion::create($request->except('residuos', 'evidencia'));

        // Guardar el archivo si se subió
        if ($request->hasFile('evidencia')) {
            $rutaArchivo = $request->file('evidencia')->store('evidencias', 'public');
            $recoleccion->update(['evidencia' => $rutaArchivo]); // Guarda la ruta en la BD
        }

        // Guardar los residuos asociados
        $residuos = json_decode($request->residuos, true);
        foreach ($residuos as $residuo) {
            RecoleccionResiduo::create([
                'id_recoleccion' => $recoleccion->id,
                'tipo' => $residuo['tipo'],
                'unidad_medida' => $residuo['unidad_medida'],
                'cantidad' => $residuo['cantidad']
            ]);
        }

        return response()->json(['message' => 'Punto de acopio guardado con éxito'], 200);
    }
}
