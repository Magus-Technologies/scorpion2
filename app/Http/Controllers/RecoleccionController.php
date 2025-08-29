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
        $tiposResiduos = $this->getData('', '', '', '')['tiposResiduoDb'];
        return view('modules.recoleccion-residuos.dashboard', compact('areas', 'plantas', 'empresas', 'tiposResiduos'));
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
        [$residuos, $tiposResiduoDb] = $this->calcularTotales($residuosRaw);
        return [
            'residuos' => $residuos,
            'tiposResiduoDb' => $tiposResiduoDb,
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
        $columns = [
            ['data' => 'codigo', 'name' => 'codigo'],
            ['data' => 'descripcion', 'name' => 'descripcion'],
        ];

        // Agrega dinámicamente cada tipo
        foreach ($datos['tiposResiduoDb'] as $tipo) {
            $columns[] = [
                'data' => 'tipo_' . $tipo->id, // la clave será tipo_ID
                'name' => $tipo->nombre
            ];
        }

        // Agrega columnas finales
        $columns[] = ['data' => 'suma', 'name' => 'suma'];
        $columns[] = ['data' => 'porcentaje', 'name' => 'porcentaje'];

        // Prepara tus rows para DataTables:
        $residuos = [];
        $contador = 1;
        foreach ($datos['residuos'] as $key => $row) {
            $item = [
                'item' => $contador++,
                'codigo' => $key,
                'descripcion' => $row['descripcion'],
                'suma' => $row['suma'],
                'porcentaje' => $row['porcentaje'],
            ];
            foreach ($datos['tiposResiduoDb'] as $tipo) {
                $item['tipo_' . $tipo->id] = $row['tipos'][$tipo->nombre] ?? 0;
            }
            $residuos[] = $item;
        }

        // Calcular totales para cada tipo
        $totales = [];
        foreach ($datos['tiposResiduoDb'] as $tipo) {
            $clave = 'tipo_' . $tipo->id;
            $totales[$clave] = array_sum(array_column($residuos, $clave));
        }
        $totales['suma'] = array_sum(array_column($residuos, 'suma'));
        $totales['porcentaje'] = 100; // O calcula la suma real de porcentajes si quieres

        return response()->json([
            'data' => $residuos,
            'columns' => $columns,
            'totales' => $totales,
        ]);
    }


    private function getCobertura($whereSql, $params)
    {
        // Consulta de cobertura con filtros
        $cobertura = DB::select("SELECT COUNT(op.id) AS total_puntos_acopio, COUNT(r.id) AS puntos_con_recoleccion
                FROM orden_trabajo o
            INNER JOIN orden_punto_acopio op ON op.id_orden = o.id
            LEFT JOIN recoleccion r ON r.orden = o.orden_numero 
                AND r.puntoacopio = op.id_punto_acopio $whereSql", $params)[0] ?? [];
        $porcentaje = 0;
        if ($cobertura->total_puntos_acopio > 0) {
            $porcentaje = round(($cobertura->puntos_con_recoleccion / $cobertura->total_puntos_acopio) * 100, 2);
        }
        $cobertura->porcentaje = $porcentaje;

        return $cobertura;
    }

    private function getMapaAcopio($whereSql, $params)
    {
        // Consulta para el mapa de acopio
        return DB::select("SELECT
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
    }

    private function getResiduos($whereSql, $params, $conditional = 'where')
    {
        // Cambiar op.id_punto_acopio por op.codigo en la consulta SQL
        $whereSql = str_replace('op.id_punto_acopio = ?', 'op.codigo = ?', $whereSql);

        return DB::select("SELECT
            op.codigo,
            op.descripcion AS punto_acopio,
            rr.tipo AS tipo_residuo,
            SUM(rr.cantidad) AS total_cantidad
        FROM
            puntos_acopio op
        LEFT JOIN recoleccion r 
            ON CONVERT(r.puntoacopio USING utf8mb4) COLLATE utf8mb4_general_ci = op.codigo
        LEFT JOIN recoleccion_residuo rr 
            ON rr.id_recoleccion = r.id
        LEFT JOIN orden_trabajo o ON o.orden_numero = r.orden
        $whereSql
        $conditional
        rr.tipo IS NOT NULL
        GROUP BY op.codigo, op.descripcion, rr.tipo
        ORDER BY op.descripcion, rr.tipo", $params);
    }

    private function sumarPorCondicion($tiposResiduoDb, $totales, $campo, $valor)
    {
        return $tiposResiduoDb->reduce(function ($carry, $tipo) use ($totales, $campo, $valor) {
            return $carry + (($tipo->$campo == $valor) ? ($totales[$tipo->nombre] ?? 0) : 0);
        }, 0);
    }

    private function construirFiltros($request)
    {
        $where = [];
        $params = [];

        foreach (['empresa', 'planta', 'orden_numero', 'fecha', 'codigo'] as $campo) {
            if ($valor = $request->input($campo)) {
                if ($campo == 'fecha') {
                    $where[] = "o.fecha_ejecucion = ?";
                    $params[] = $valor;
                } else if ($campo == 'codigo') {
                    $where[] = "op.id_punto_acopio = ?";
                    $params[] = $valor;
                } else {
                    $where[] = "o.{$campo} = ?";
                    $params[] = $valor;
                }
            }
        }

        $whereSql = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
        $condicion = count($where) > 0 ? 'and' : 'where';

        return compact('whereSql', 'params', 'condicion', 'where');
    }

    private function calcularTotales($residuosRaw)
    {
        // 1. Obtener tipos de residuo desde la base de datos:
        $tiposResiduoDb = TipoResiduo::where('estado', 1)->get();
        $tiposResiduoNombres = $tiposResiduoDb->pluck('nombre')->toArray();

        // 2. Normalizar los tipos igual que en tu función normalizarTipoResiduoNew
        $tiposResiduo = array_map(fn($tipo) => $tipo, $tiposResiduoNombres);

        // 3. Agrupar datos en matriz asociativa
        $residuos = [];
        $tipos = [];
        foreach ($residuosRaw as $row) {
            $keyTipo = $row->tipo_residuo;
            $residuos[$row->codigo]['descripcion'] = $row->punto_acopio;
            $residuos[$row->codigo]['tipos'][$keyTipo] = $row->total_cantidad;
            $tipos = array_unique(array_merge($tipos, [$keyTipo]));
        }

        // 4. Inicializar $totales dinámicamente:
        $totales = [];
        foreach ($tiposResiduo as $tipo) {
            $totales[$tipo] = 0;
        }
        $totales['total_kilos'] = 0;

        // 5. Sumar los totales por tipo en el loop:
        foreach ($residuos as $key => $residuo) {
            $tiposAcopio = $residuo['tipos'];
            $suma = 0;

            foreach ($tiposResiduo as $tipo) {
                $cantidad = $tiposAcopio[$tipo] ?? 0;
                $totales[$tipo] += $cantidad;
                $suma += $cantidad;
            }

            $residuos[$key]['suma'] = $suma;
            $totales['total_kilos'] += $suma;
        }

        // 6. Calcular porcentajes
        foreach ($residuos as $key => $residuo) {
            $suma = $residuo['suma'];
            $residuos[$key]['porcentaje'] = $totales['total_kilos'] > 0 ? round(($suma / $totales['total_kilos']) * 100, 2) : 0;
        }

        foreach ($totales as $key => $total) {
            foreach ($tiposResiduoDb as $tipo) {
                if ($tipo->nombre == $key) {
                    $tipo->cantidad = $total;
                }
            }
        }

        // Obtener totales por condiciones (peligrosos, no peligrosos, reaprovechables)
        $totalesPeligros = $this->sumarPorCondicion($tiposResiduoDb, $totales, 'es_peligroso', 1);
        $totalesNoPeligros = $this->sumarPorCondicion($tiposResiduoDb, $totales, 'es_peligroso', 0);
        $reaprovechables = $this->sumarPorCondicion($tiposResiduoDb, $totales, 'es_reaprovechable', 1);
        $noreaprovechables = $this->sumarPorCondicion($tiposResiduoDb, $totales, 'es_reaprovechable', 0);

        return [$residuos, $tiposResiduoDb, $totalesPeligros, $totalesNoPeligros, $reaprovechables, $noreaprovechables];
    }

    public function grafica(Request $request)
    {
        // Armado de WHERE dinámico y parámetros
        extract($this->construirFiltros($request));
        // Cobertura con filtros
        $cobertura = $this->getCobertura($whereSql, $params);

        // Consulta para el mapa
        $mapaAcopio = $this->getMapaAcopio($whereSql, $params);

        // Consulta de residuos con filtros
        $residuosRaw = $this->getResiduos($whereSql, $params, count($where) > 0 ? 'and' : 'where');

        [$residuos, $tiposResiduoDb, $totalesPeligros, $totalesNoPeligros, $reaprovechables, $noreaprovechables] = $this->calcularTotales($residuosRaw);

        // Obtener empresas y plantas para el filtro
        $empresas = EmpresaGlobal::all();
        $plantas = [];
        if ($empresaSeleccionada = $request->input('empresa')) {
            $empresa = EmpresaGlobal::where('razon_social', $empresaSeleccionada)->first();
            if ($empresa) {
                $plantas = Planta::where('id_empresa', $empresa->id)->get();
            }
        }

        $ordenes = [];
        if (($empresaSeleccionada = $request->input('empresa')) && ($plantaSeleccionada = $request->input('planta'))) {
            $ordenes = OrdenTrabajo::where('planta', $plantaSeleccionada)->get();
        }

        return view('modules.recoleccion-residuos.grafica', compact(
            'cobertura',
            'mapaAcopio',
            'residuos',
            'totalesPeligros',
            'totalesNoPeligros',
            'noreaprovechables',
            'reaprovechables',
            'empresas',
            'plantas',
            'ordenes',
            'tiposResiduoDb',
        ));
    }

    public function reporte(Request $request)
    {
        // Obtener filtros
        $empresa = $request->get('empresa');
        $planta = $request->get('planta');
        $area = $request->get('area');
        $fecha = $request->get('fecha');
        $generador = $request->get('generador');

        // Construir filtros SQL
        $whereSql = 'WHERE 1=1';
        $params = [];

        if ($empresa) {
            $whereSql .= ' AND eg.razon_social = ?';
            $params[] = $empresa;
        }

        if ($planta) {
            $whereSql .= ' AND p.nombres_planta = ?';
            $params[] = $planta;
        }

        if ($area) {
            $whereSql .= ' AND ae.denominacion = ?';
            $params[] = $area;
        }

        if ($fecha) {
            $whereSql .= ' AND DATE(r.fecha) = ?';
            $params[] = $fecha;
        }

        if ($generador) {
            $whereSql .= ' AND eg2.razon_social = ?';
            $params[] = $generador;
        }

        // Datos para filtros
        $empresas = EmpresaGlobal::all(); // Mantengo este si es el modelo correcto
        $plantas = Planta::all();
        $areas = AreaEmpresa::all();
        $generadores = EmpresaGlobal::where('condicion', 'GENERADOR')->get();

        // Datos según características (Peligroso/No Peligroso/Régimen especial)
        $caracteristicas = DB::select("
        SELECT 
            tr.es_peligroso as tipo,
            SUM(rr.cantidad * 1) as total_kg,
            ROUND((SUM(rr.cantidad * 1) * 100.0 / (
                SELECT SUM(rr2.cantidad * 1) 
                FROM recoleccion r2 
                INNER JOIN recoleccion_residuo rr2 ON r2.id = rr2.id_recoleccion
                INNER JOIN tipo_residuo tr2 ON rr2.tipo = tr2.nombre
                INNER JOIN orden_trabajo ot2 ON r2.orden = ot2.orden_numero
                INNER JOIN planta p2 ON ot2.planta = p2.nombres_planta
                INNER JOIN empresas eg2 ON p2.id_empresa = eg2.id
                LEFT JOIN area_empresa ae2 ON p2.id = ae2.id_planta
                LEFT JOIN empresas eg3 ON ot2.empresa = eg3.razon_social
                $whereSql
            )), 1) as porcentaje
        FROM recoleccion r
        INNER JOIN recoleccion_residuo rr ON r.id = rr.id_recoleccion
        INNER JOIN tipo_residuo tr ON rr.tipo = tr.nombre
        INNER JOIN orden_trabajo ot ON r.orden = ot.orden_numero
        INNER JOIN planta p ON ot.planta = p.nombres_planta
        INNER JOIN empresas eg ON p.id_empresa = eg.id
        LEFT JOIN area_empresa ae ON p.id = ae.id_planta
        LEFT JOIN empresas eg2 ON ot.empresa = eg2.razon_social
        $whereSql
        GROUP BY tr.es_peligroso
        ORDER BY total_kg DESC
    ", array_merge($params, $params));

        // Datos por áreas
        $areas_data = DB::select("
        SELECT 
            COALESCE(ae.denominacion_area, 'Sin área') as area,
            SUM(CASE WHEN tr.es_peligroso = 1 THEN rr.cantidad * 1 ELSE 0 END) as peligroso,
            SUM(CASE WHEN tr.es_peligroso = 0 THEN rr.cantidad * 1 ELSE 0 END) as no_peligroso,
            SUM(CASE WHEN tr.es_reaprovechable = 1 THEN rr.cantidad * 1 ELSE 0 END) as regimen_especial,
            SUM(rr.cantidad * 1) as total,
            ROUND((SUM(rr.cantidad * 1) * 100.0 / (
                SELECT SUM(rr2.cantidad * 1) 
                FROM recoleccion r2 
                INNER JOIN recoleccion_residuo rr2 ON r2.id = rr2.id_recoleccion
                INNER JOIN tipo_residuo tr2 ON rr2.tipo = tr2.nombre
                INNER JOIN orden_trabajo ot2 ON r2.orden = ot2.orden_numero
                INNER JOIN planta p2 ON ot2.planta = p2.nombres_planta
                INNER JOIN empresas eg2 ON p2.id_empresa = eg2.id
                LEFT JOIN area_empresa ae2 ON p2.id = ae2.id_planta
                LEFT JOIN empresas eg3 ON ot2.empresa = eg3.razon_social
                $whereSql
            )), 1) as porcentaje
        FROM recoleccion r
        INNER JOIN recoleccion_residuo rr ON r.id = rr.id_recoleccion
        INNER JOIN tipo_residuo tr ON rr.tipo = tr.nombre
        INNER JOIN orden_trabajo ot ON r.orden = ot.orden_numero
        INNER JOIN planta p ON ot.planta = p.nombres_planta
        INNER JOIN empresas eg ON p.id_empresa = eg.id
        LEFT JOIN area_empresa ae ON p.id = ae.id_planta
        LEFT JOIN empresas eg2 ON ot.empresa = eg2.razon_social
        $whereSql
        GROUP BY ae.denominacion_area
        ORDER BY total DESC
    ", array_merge($params, $params));

        // Top 5 residuos más recolectados
        $top5_residuos = DB::select("
        SELECT 
            tr.nombre as residuo,
            COALESCE(ae.denominacion_area, 'Sin área') as area,
            SUM(rr.cantidad * 1) as total_kg,
            ROUND((SUM(rr.cantidad * 1) * 100.0 / (
                SELECT SUM(rr2.cantidad * 1) 
                FROM recoleccion r2 
                INNER JOIN recoleccion_residuo rr2 ON r2.id = rr2.id_recoleccion
                INNER JOIN tipo_residuo tr2 ON rr2.tipo = tr2.nombre
                INNER JOIN orden_trabajo ot2 ON r2.orden = ot2.orden_numero
                INNER JOIN planta p2 ON ot2.planta = p2.nombres_planta
                INNER JOIN empresas eg2 ON p2.id_empresa = eg2.id
                LEFT JOIN area_empresa ae2 ON p2.id = ae2.id_planta
                LEFT JOIN empresas eg3 ON ot2.empresa = eg3.razon_social
                $whereSql
            )), 1) as porcentaje
        FROM recoleccion r
        INNER JOIN recoleccion_residuo rr ON r.id = rr.id_recoleccion
        INNER JOIN tipo_residuo tr ON rr.tipo = tr.nombre
        INNER JOIN orden_trabajo ot ON r.orden = ot.orden_numero
        INNER JOIN planta p ON ot.planta = p.nombres_planta
        INNER JOIN empresas eg ON p.id_empresa = eg.id
        LEFT JOIN area_empresa ae ON p.id = ae.id_planta
        LEFT JOIN empresas eg2 ON ot.empresa = eg2.razon_social
        $whereSql
        GROUP BY tr.nombre, ae.denominacion_area
        ORDER BY total_kg DESC
        LIMIT 5
    ", array_merge($params, $params));

        // Total recolectado
        $total_recolectado = DB::select("
        SELECT SUM(rr.cantidad * 1) as total
        FROM recoleccion r
        INNER JOIN recoleccion_residuo rr ON r.id = rr.id_recoleccion
        INNER JOIN tipo_residuo tr ON rr.tipo = tr.nombre
        INNER JOIN orden_trabajo ot ON r.orden = ot.orden_numero
        INNER JOIN planta p ON ot.planta = p.nombres_planta
        INNER JOIN empresas eg ON p.id_empresa = eg.id
        LEFT JOIN area_empresa ae ON p.id = ae.id_planta
        LEFT JOIN empresas eg2 ON ot.empresa = eg2.razon_social
        $whereSql
    ", $params)[0]->total ?? 0;

        return view('modules.recoleccion-residuos.reporte', compact(
            'empresas',
            'plantas',
            'areas',
            'generadores',
            'caracteristicas',
            'areas_data',
            'top5_residuos',
            'total_recolectado'
        ));
    }
}
