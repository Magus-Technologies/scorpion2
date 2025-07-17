<?php

namespace App\Http\Controllers;

use App\Models\AreaEmpresa;
use App\Models\CondicionContenedor;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Lugares;
use App\Models\Medida;
use App\Models\OrdenPersonal;
use App\Models\OrdenPuntosAcopio;
use App\Models\OrdenTrabajo;
use App\Models\Planta;
use App\Models\PuntoAcopio;
use App\Models\Recoleccion;
use App\Models\RecoleccionResiduo;
use App\Models\TipoResiduo;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\DB;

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
        // 1️⃣ Obtener las últimas IDs por orden y puntoacopio
        $recolecciones = Recoleccion::select(DB::raw('MAX(id) as id'))
            ->groupBy('orden', 'puntoacopio')
            ->pluck('id');

        // 2️⃣ Obtener todas las filas completas
        $result = Recoleccion::whereIn('id', $recolecciones)->get();

        // 3️⃣ Obtener mapa de códigos de acopio
        $nombresAcopio = PuntoAcopio::pluck('descripcion', 'codigo')->toArray();

        // 4️⃣ Cambiar texto de puntoacopio
        foreach ($result as $recoleccion) {
            if (isset($nombresAcopio[$recoleccion->puntoacopio])) {
                $recoleccion->puntoacopio .= ' - ' . $nombresAcopio[$recoleccion->puntoacopio];
            }
        }

        // 5️⃣ Obtener sumatoria de residuos correctamente
        $recoleccionResiduos = RecoleccionResiduo::select('id_recoleccion', DB::raw('SUM(cantidad) as cantidad'))
            ->whereIn('id_recoleccion', $recolecciones)
            ->groupBy('id_recoleccion')
            ->get();

        // 6️⃣ Convertir a mapa para acceso rápido
        $residuosMap = $recoleccionResiduos->pluck('cantidad', 'id_recoleccion');

        // 7️⃣ Asignar residuos al resultado
        $result->each(function ($item) use ($residuosMap) {
            $item->residuos = $residuosMap[$item->id] ?? 0;
        });

        return response()->json($result);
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

        // if ($request->filled('empresa')) {
        //     $query->where('empresa', $request->empresa);
        // }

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

        // if ($empresa) {
        //     $query->where('empresa', $empresa);
        // }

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
        $recoleccion = Recoleccion::where('orden', $request->codigo)->get();
        $puntosRecolectados = $request->es_edit == "false" ? $recoleccion->pluck('puntoacopio')->toArray() : [];
        $puntosAcopio = OrdenPuntosAcopio::where('id_orden', $orden->id)->get();
        $puntos = [];
        foreach ($puntosAcopio as $punto) {
            // Solo agrega si NO está en recolección
            if (!in_array($punto->id_punto_acopio, $puntosRecolectados)) {
                $puntos[] = PuntoAcopio::where('codigo', $punto->id_punto_acopio)->first();
            }
        }
        $respuesta = [
            "orden" => $orden,
            "lider" => $lider,
            "vehiculo" => $vehiculo,
            "puntos" => $puntos
        ];
        return response()->json($respuesta);
    }

    public function create($id = null)
    {
        $recoleccion = null;
        $residuos = null;
        // Si se pasa un ID, buscar la recolección y sus residuos
        if ($id) {
            $recoleccion = Recoleccion::find($id);
            $residuos = RecoleccionResiduo::where('id_recoleccion', $recoleccion->id)->get();
        }

        $ordenes = OrdenTrabajo::whereIn('id', function ($query) {
            $query->select('id_orden')
                ->from('orden_personal')
                ->groupBy('id_orden')
                ->havingRaw('MIN(firmado) = 2 AND MAX(firmado) = 2');
        })->orderBy('orden_numero', 'desc')->get();

        $tipos = TipoResiduo::orderBy('nombre', 'asc')->get();
        $condicionesContenedor = CondicionContenedor::all();
        $medidas = Medida::all();
        return view('modules.recoleccion-residuos.recoleccion-create', compact('ordenes', 'tipos', 'condicionesContenedor', 'medidas', 'recoleccion', 'residuos'));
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
        if ($request->id_recoleccion) {
            $recoleccion = Recoleccion::findOrFail($request->id_recoleccion);
            $recoleccion->update($request->except('residuos', 'evidencia'));
        } else {
            $recoleccion = Recoleccion::create($request->except('residuos', 'evidencia'));
        }

        // Guardar evidencia si se subió archivo
        if ($request->hasFile('evidencia')) {
            $rutaArchivo = $request->file('evidencia')->store('evidencias', 'public');
            $recoleccion->update(['evidencia' => $rutaArchivo]);
        }

        // Guardar o actualizar residuos asociados
        $residuos = json_decode($request->residuos, true);

        foreach ($residuos as $residuo) {
            RecoleccionResiduo::updateOrCreate(
                [
                    'id_recoleccion' => $recoleccion->id,
                    'tipo' => $residuo['tipo']
                ],
                [
                    'unidad_medida' => $residuo['unidad_medida'],
                    'cantidad' => $residuo['cantidad']
                ]
            );
        }

        return response()->json(['message' => 'Punto de acopio guardado con éxito'], 200);
    }

    public function dashboard(Request $request)
    {
        $areas = AreaEmpresa::all();
        $plantas = Planta::all();
        $empresas = EmpresaGlobal::all();
        $totales = $this->getData('', '', '', '')['totales'];
        return view('modules.recoleccion-residuos.dashboard', compact('areas', 'plantas', 'empresas', 'totales'));
    }

    private function getData($empresa = '', $planta = '', $area = '', $dateFilter = '')
    {
        // Otros filtros
        $empresaFilter = $empresa ? "AND l.asignado = '$empresa'" : "";
        $plantaFilter = $planta ? "AND l.planta = '$planta'" : "";
        $areaFilter = $area ? "AND p.area = '$area'" : "";

        // Consulta SQL con filtros dinámicos
        $residuosRaw = DB::select("SELECT
                p.codigo,
                p.descripcion AS punto_acopio,
                rr.tipo AS tipo_residuo,
                SUM( rr.cantidad ) AS total_cantidad
            FROM
                puntos_acopio p
                INNER JOIN lugares l ON CONVERT (l.codigo USING utf8mb4 ) = CONVERT (p.codigo USING utf8mb4 )
                LEFT JOIN recoleccion r ON CONVERT ( r.puntoacopio USING utf8mb4 ) COLLATE utf8mb4_general_ci = p.codigo
                LEFT JOIN recoleccion_residuo rr ON rr.id_recoleccion = r.id
            WHERE
                rr.tipo IS NOT NULL
                $dateFilter
                $empresaFilter
                $plantaFilter
                $areaFilter
            GROUP BY
                p.codigo,
                p.descripcion,
                rr.tipo
            ORDER BY
                p.descripcion,
                rr.tipo");

        // Agrupar datos en matriz asociativa
        $residuos = [];
        $tipos = [];

        foreach ($residuosRaw as $row) {
            $keyTipo = $this->normalizarTipoResiduoNew(trim($row->tipo_residuo));

            $residuos[$row->codigo]['descripcion'] = $row->punto_acopio;
            $residuos[$row->codigo]['tipos'][$keyTipo] = $row->total_cantidad;

            if (!in_array($keyTipo, $tipos)) {
                $tipos[] = $keyTipo;
            }
        }

        $totales = [
            'noreaprovechables' => 0,
            'plastico' => 0,
            'metales' => 0,
            'papelcarton' => 0,
            'vidrio' => 0,
            'organicos' => 0,
            'peligrososnoreaprovechables' => 0,
            'hospitalariosbiocontaminados' => 0,
            'total_kilos' => 0,
        ];

        foreach ($residuos as $key => $residuo) {
            $tiposRow = $residuo['tipos'];

            $noreaprovechables = $tiposRow['noreaprovechables'] ?? 0;
            $plastico = $tiposRow['plstico'] ?? 0;
            $metales = $tiposRow['metales'] ?? 0;
            $papelcarton = $tiposRow['papelcartn'] ?? 0;
            $vidrio = $tiposRow['vidrio'] ?? 0;
            $organicos = $tiposRow['orgnicos'] ?? 0;
            $peligrosos = $tiposRow['peligrososnoreaprovechables'] ?? 0;
            $hospitalarios = $tiposRow['hospitalariosbiocontaminados'] ?? 0;

            $suma = $noreaprovechables + $plastico + $metales + $papelcarton + $vidrio + $organicos + $peligrosos + $hospitalarios;

            $residuos[$key]['suma'] = $suma;
            $totales['total_kilos'] += $suma;

            // Acumular totales individuales
            $totales['noreaprovechables'] += $noreaprovechables;
            $totales['plastico'] += $plastico;
            $totales['metales'] += $metales;
            $totales['papelcarton'] += $papelcarton;
            $totales['vidrio'] += $vidrio;
            $totales['organicos'] += $organicos;
            $totales['peligrososnoreaprovechables'] += $peligrosos;
            $totales['hospitalariosbiocontaminados'] += $hospitalarios;
        }

        foreach ($residuos as $key => $residuo) {
            $suma = $residuo['suma'];
            $residuos[$key]['porcentaje'] = $totales['total_kilos'] > 0 ? round(($suma / $totales['total_kilos']) * 100, 2) : 0;
        }
        return [
            'residuos' => $residuos,
            'totales' => $totales,
            'tipos' => $tipos
        ];
    }

    public function data(Request $request)
    {
        $empresa = $request->input('empresa');
        $planta = $request->input('planta');
        $area = $request->input('area');
        $daterange = $request->input('daterange');

        $dateFilter = '';
        if ($daterange) {
            // Separar por "to" o "-"
            $dates = preg_split('/\s*(to|-)\s*/', $daterange);

            try {
                if (count($dates) == 2) {
                    // Rango de fechas
                    $from = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->format('Y-m-d');
                    $to = Carbon::createFromFormat('d/m/Y', trim($dates[1]))->format('Y-m-d');
                    $dateFilter = "AND r.fecha BETWEEN '$from' AND '$to'";
                } elseif (count($dates) == 1 && trim($dates[0]) != '') {
                    // Solo una fecha seleccionada
                    $from = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->format('Y-m-d');
                    $dateFilter = "AND r.fecha = '$from'";
                }
            } catch (\Exception $e) {
                // Si el formato no es válido, no se filtra por fecha
            }
        }

        // ¡Asegúrate de pasar los filtros!
        $datos = $this->getData($empresa, $planta, $area, $dateFilter);

        // Convierte el array asociativo a un array indexado
        $residuos = [];
        $contador = 1;
        foreach ($datos['residuos'] as $codigo => $item) {
            $residuos[] = [
                'item' => $contador++,
                'codigo' => $codigo,
                'descripcion' => $item['descripcion'],
                'noreaprovechables' => $item['tipos']['noreaprovechables'] ?? 0,
                'plastico' => $item['tipos']['plstico'] ?? 0,
                'metales' => $item['tipos']['metales'] ?? 0,
                'papelcarton' => $item['tipos']['papelcartn'] ?? 0,
                'vidrio' => $item['tipos']['vidrio'] ?? 0,
                'organicos' => $item['tipos']['orgnicos'] ?? 0,
                'organicos2' => $item['tipos']['orgnicos'] ?? 0, // Si necesitas separar, cámbialo
                'peligrosos' => $item['tipos']['peligrososnoreaprovechables'] ?? 0,
                'hospitalarios' => $item['tipos']['hospitalariosbiocontaminados'] ?? 0,
                'suma' => $item['suma'],
                'porcentaje' => $item['porcentaje'],
            ];
        }

        return response()->json([
            'data' => $residuos,
            'totales' => $datos['totales']
        ]);
    }

    private function normalizarTipoResiduoNew($tipo)
    {
        $tipo = strtolower($tipo); // minúsculas
        $tipo = iconv('UTF-8', 'ASCII//TRANSLIT', $tipo); // quita tildes
        $tipo = preg_replace('/[^a-z0-9]/', '', $tipo); // quita espacios y símbolos
        return $tipo;
    }

    public function grafica(Request $request)
    {
        // Recoger filtros del request
        $empresa = $request->input('empresa');
        $planta = $request->input('planta');
        $ordenNumero = $request->input('orden_numero');
        $fecha = $request->input('fecha');
        // Armado de WHERE dinámico y parámetros
        $where = [];
        $params = [];

        if ($empresa) {
            $where[] = 'o.empresa = ?';
            $params[] = $empresa;
        }
        if ($planta) {
            $where[] = 'o.planta = ?';
            $params[] = $planta;
        }
        if ($ordenNumero) {
            $where[] = 'o.orden_numero = ?';
            $params[] = $ordenNumero;
        }

        if ($fecha) {
            $where[] = 'o.fecha_ejecucion = ?';
            $params[] = $fecha;
        }

        $whereSql = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

        // Consulta de cobertura con filtros
        $cobertura = DB::select("SELECT
                COUNT(op.id) AS total_puntos_acopio,
                COUNT(r.id) AS puntos_con_recoleccion
            FROM
                orden_trabajo o
            INNER JOIN orden_punto_acopio op ON op.id_orden = o.id
            LEFT JOIN recoleccion r 
                ON r.orden = o.orden_numero 
                AND r.puntoacopio = op.id_punto_acopio
            $whereSql", $params)[0] ?? [];

        $porcentaje = 0;
        if ($cobertura->total_puntos_acopio > 0) {
            $porcentaje = round(($cobertura->puntos_con_recoleccion / $cobertura->total_puntos_acopio) * 100, 2);
        }
        $cobertura->porcentaje = $porcentaje;

        // Consulta para el mapa
        $mapaAcopio = DB::select("SELECT
                l.lat,
                l.lon,
                CASE 
                    WHEN r.id IS NOT NULL THEN 1 
                    ELSE 0 
                END AS tiene_recoleccion,
                vista, lugar, clasificacion, l.planta, l.area, l.codigo, obs
            FROM
                orden_trabajo o
            INNER JOIN orden_punto_acopio op ON op.id_orden = o.id
            LEFT JOIN recoleccion r ON r.orden = o.orden_numero 
                AND r.puntoacopio = op.id_punto_acopio
            INNER JOIN lugares l ON l.codigo = op.id_punto_acopio
            $whereSql", $params);


        $conditional = count($where) > 0 ? 'and' : 'where';
        // Consulta de residuos con filtros
        $residuosRaw = DB::select("SELECT
                p.codigo,
                p.descripcion AS punto_acopio,
                rr.tipo AS tipo_residuo,
                SUM(rr.cantidad) AS total_cantidad
            FROM
                puntos_acopio p
            LEFT JOIN recoleccion r 
                ON CONVERT(r.puntoacopio USING utf8mb4) COLLATE utf8mb4_general_ci = p.codigo
            LEFT JOIN recoleccion_residuo rr 
                ON rr.id_recoleccion = r.id
            LEFT JOIN orden_trabajo o ON o.orden_numero = r.orden
            $whereSql
            $conditional
            rr.tipo IS NOT NULL
            GROUP BY p.codigo, p.descripcion, rr.tipo
            ORDER BY p.descripcion, rr.tipo", $params);

        // Agrupar datos en matriz asociativa
        $residuos = [];
        $tipos = [];

        foreach ($residuosRaw as $row) {
            $keyTipo = $this->normalizarTipoResiduoNew(trim($row->tipo_residuo));

            $residuos[$row->codigo]['descripcion'] = $row->punto_acopio;
            $residuos[$row->codigo]['tipos'][$keyTipo] = $row->total_cantidad;

            if (!in_array($keyTipo, $tipos)) {
                $tipos[] = $keyTipo;
            }
        }

        $totales = [
            'noreaprovechables' => 0,
            'plastico' => 0,
            'metales' => 0,
            'papelcarton' => 0,
            'vidrio' => 0,
            'organicos' => 0,
            'organicosnoreaprovechables' => 0,
            'peligrososnoreaprovechables' => 0,
            'peligrososnoreaprovechables' => 0,
            'hospitalariosbiocontaminados' => 0,
            'total_kilos' => 0,
        ];
        // dd($residuos);
        foreach ($residuos as $key => $residuo) {
            $tipos = $residuo['tipos'];

            $noreaprovechables = $tipos['noreaprovechables'] ?? 0;
            $plastico = $tipos['plstico'] ?? 0;
            $metales = $tipos['metales'] ?? 0;
            $papelcarton = $tipos['papelcartn'] ?? 0;
            $vidrio = $tipos['vidrio'] ?? 0;
            $organicos = $tipos['orgnicosreaprovechables'] ?? 0;
            $peligrosos = $tipos['peligrososnoreaprovechables'] ?? 0;
            $hospitalarios = $tipos['hospitalariosbiocontaminados'] ?? 0;

            $suma = $noreaprovechables + $plastico + $metales + $papelcarton + $vidrio + $organicos + $peligrosos + $hospitalarios;

            $residuos[$key]['suma'] = $suma;
            $totales['total_kilos'] += $suma;

            // Acumular totales individuales
            $totales['noreaprovechables'] += $noreaprovechables;
            $totales['plastico'] += $plastico;
            $totales['metales'] += $metales;
            $totales['papelcarton'] += $papelcarton;
            $totales['vidrio'] += $vidrio;
            $totales['organicos'] += $organicos;
            $totales['peligrososnoreaprovechables'] += $peligrosos;
            $totales['hospitalariosbiocontaminados'] += $hospitalarios;
        }

        foreach ($residuos as $key => $residuo) {
            $suma = $residuo['suma'];
            $residuos[$key]['porcentaje'] = $totales['total_kilos'] > 0 ? round(($suma / $totales['total_kilos']) * 100, 2) : 0;
        }

        $valores = array_slice($totales, 0, -1);

        $totalesPeligros = $totales['peligrososnoreaprovechables'] + $totales['hospitalariosbiocontaminados'];
        $totalesNoPeligros = $totales['noreaprovechables'] + $totales['plastico'] + $totales['metales'] + $totales['papelcarton'] + $totales['vidrio'] + $totales['organicos'];

        $noreaprovechables = $totales['noreaprovechables'] + $totales['organicos'] + $totales['peligrososnoreaprovechables'] + $totales['hospitalariosbiocontaminados'];
        $reaprovechables = $totales['plastico'] + $totales['metales'] + $totales['papelcarton'] + $totales['vidrio'] + $totales['organicos'];

        $empresas = EmpresaGlobal::all();
        $plantas = [];
        if ($empresaSeleccionada = $request->input('empresa')) {
            $empresa = EmpresaGlobal::where('razon_social', $empresaSeleccionada)->first();
            if ($empresa) {
                $plantas = Planta::where('id_empresa', $empresa->id)->get();
            }
        }

        $ordenes = [];
        if ($empresaSeleccionada = $request->input('empresa') && $plantaSeleccionada = $request->input('planta')) {
            $ordenes = OrdenTrabajo::where('planta', $plantaSeleccionada)->get();
        }

        return view('modules.recoleccion-residuos.grafica', compact('cobertura', 'mapaAcopio', 'residuos', 'totales', 'valores', 'totalesPeligros', 'totalesNoPeligros', 'noreaprovechables', 'reaprovechables', 'empresas', 'plantas', 'ordenes'));
    }
}
