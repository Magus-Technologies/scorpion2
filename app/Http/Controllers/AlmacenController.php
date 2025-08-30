<?php

namespace App\Http\Controllers;

use App\Models\AcondicionamientoPrevio;
use App\Models\Almacen;
use App\Models\AlmacenResiduo;
use App\Models\AreaEmpresa;
use App\Models\Carroceria;
use App\Models\CondicionContenedor;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\Lugares;
use App\Models\Medida;
use App\Models\Planta;
use App\Models\Residuo;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AlmacenController extends Controller
{
    public function index()
    {
        $fecha = Carbon::now()->format('Y-m-d'); // Obtiene la fecha en formato 2025-07-30
        $hora = Carbon::now()->format('H:i');    // Obtiene la hora en formato 21:37
        $tipoVehiculo = Carroceria::all();
        $operarios = Empleado::where('categoria', 'OBRERO')->where('status', 'ACTIVO')->get();
        $residuos = Residuo::all();
        $medidas = Medida::all();
        $lugares = Lugares::all();
        $condicionesContenedor = CondicionContenedor::all();
        $acondicionamientos = AcondicionamientoPrevio::all();
        $empresas = EmpresaGlobal::all();
        return view('modules.almacen', compact('fecha', 'hora', 'tipoVehiculo', 'operarios', 'residuos', 'medidas', 'lugares', 'condicionesContenedor', 'acondicionamientos', 'empresas'));
    }

    public function getAll()
    {
        $almacenes = Almacen::all();
        return response()->json($almacenes);
    }

    public function store(Request $request)
    {

        // Crea el almacenamiento temporal
        $almacen = Almacen::create($request->except('evidencia', 'residuos'));

        // Si hay evidencia, guárdala
        if ($request->hasFile('evidencia') && $request->file('evidencia')) {
            $almacen->evidencia = $request->file('evidencia')->store('evidencias');
        }

        $almacen->id_planta = session('id_planta');
        $almacen->save();
        // Guarda todos los residuos
        if ($request->has('residuos')) {
            foreach ($request->input('residuos') as $residuo) {
                $almacen->residuos()->create([
                    'residuo_id' => $residuo['residuo_id'] ?? null,
                    'cantidad'         => $residuo['cantidad'] ?? 0,
                    'unidad'           => $residuo['unidad'] ?? '',
                    'calidad'          => $residuo['calidad'] ?? '',
                    'acondicionamiento' => $residuo['acondicionamiento'] ?? '',
                    'almacen_destino'  => $residuo['almacen_destino'] ?? '',
                    'peso'             => $residuo['peso'] ?? 0,
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function getOne($id)
    {
        $almacen = Almacen::with(['residuos'])->find($id);

        foreach ($almacen->residuos as $residuo) {
            $residuoAsignado = Residuo::find($residuo->residuo_id);
            $residuo->nombre = $residuoAsignado ? $residuoAsignado->nombre : 'N/A';
        }

        return response()->json($almacen);
    }

    public function update(Request $request, $id)
    {
        // Busca el almacenamiento temporal
        $almacen = Almacen::findOrFail($id);

        // Actualiza los campos excepto evidencia y residuos
        $almacen->fill($request->except('evidencia', 'residuos'));

        // Si hay evidencia, guárdala
        if ($request->hasFile('evidencia')) {
            $almacen->evidencia = $request->file('evidencia')->store('evidencias');
        }

        $almacen->id_planta = session('id_planta');
        $almacen->save();

        // Elimina los residuos anteriores
        $almacen->residuos()->delete();

        // Guarda todos los residuos nuevos
        if ($request->has('residuos')) {
            foreach ($request->input('residuos') as $residuo) {
                $almacen->residuos()->create([
                    'residuo_id'        => $residuo['residuo_id'] ?? null,
                    'cantidad'          => $residuo['cantidad'] ?? 0,
                    'unidad'            => $residuo['unidad'] ?? '',
                    'calidad'           => $residuo['calidad'] ?? '',
                    'acondicionamiento' => $residuo['acondicionamiento'] ?? '',
                    'almacen_destino'   => $residuo['almacen_destino'] ?? '',
                    'peso'              => $residuo['peso'] ?? 0,
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function delete($id)
    {
        AlmacenResiduo::where('almacenamiento_id', $id)->delete();
        Almacen::destroy($id);
        return response()->json(['success' => true]);
    }

    public function voucherPdf(Request $request)
    {
        $data = $request->all();

        // Genera el nombre del archivo PDF
        $filename = 'voucher_' . uniqid() . '.pdf';

        // Genera el QR con el nombre del archivo
        $qr = QrCode::format('png')->size(120)->generate($filename);
        // Si no tienes QrCode instalado: composer require simplesoftwareio/simple-qrcode
        // Prepara los datos para la vista
        $viewData = [
            'fecha' => $data['fecha'] ?? '',
            'hora' => $data['hora'] ?? '',
            'origen' => $data['origen'] ?? '',
            'generador' => $data['generador'] ?? '',
            'datos_generador' => $data['datos_generador'] ?? '',
            'planta' => Planta::where('id', session('id_planta') ?? '')->first()->denominacion_planta ?? '',
            'area' => $data['area'] ?? '',
            'lugar_especifico' => $data['lugar_especifico'] ?? '',
            'vehiculo' => $data['vehiculo'] ?? '',
            'placa' => $data['placa'] ?? '',
            'entregado_por' => $data['entregado_por'] ?? '',
            'recepcionado_por' => $data['recepcionado_por'] ?? '',
            'residuos' => $data['residuos'] ?? [],
            'observaciones' => $data['observaciones'] ?? '',
            'qr' => base64_encode($qr),
        ];

        $html = view('reportes.voucher-residuos', $viewData)->render();

        $dompdf = new \Dompdf\Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf->setOptions($options);

        $dompdf->setPaper([0, 0, 326.77, 550.65]);
        $dompdf->loadHtml($html);
        $dompdf->render();

        Storage::disk('public')->put('vouchers/' . $filename, $dompdf->output());

        return response()->json([
            'url' => asset('storage/vouchers/' . $filename)
        ]);
    }

    public function reportePdf()
    {
        $data = [];
        $almacenes = Almacen::with(['residuos'])->get();
        foreach ($almacenes as $almacen) {
            foreach ($almacen->residuos as $residuo) {
                $residuoAsignado = Residuo::find($residuo->residuo_id);
                if ($residuoAsignado) {
                    $data[] = [
                        'id' => $residuo->id,
                        'fecha' => $almacen->fecha,
                        'responsable' => $almacen->recepcionado_por,
                        'almacen' => $residuo->almacen_destino,
                        'por_peligrosidad' => $residuoAsignado->por_peligrosidad,
                        'por_valorizacion' => $residuoAsignado->por_valorizacion,
                        'nombre' => $residuoAsignado->nombre,
                        'cantidad' => $residuo->cantidad,
                        'unidad' => $residuo->unidad,
                    ];
                }
            }
        }

        $html = view('reportes.reporte-residuos', compact('data'))->render();

        $dompdf = new \Dompdf\Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        // Mostramos el PDF en el navegador sin guardarlo
        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="reporte-residuos.pdf"');
    }

    public function getGenerador(Request $request)
    {
        $idPlanta = session('id_planta');
        $idEmpresa = Planta::find($idPlanta)->id_empresa;
        $idEmpresa = EmpresaGlobal::find($idEmpresa)->id_organizacion;
        $empresas = EmpresaGlobal::where('id_organizacion', $idEmpresa)->where('condicion', $request->condicion)->get();
        return response()->json($empresas);
    }

    public function getArea(Request $request)
    {
        $idPlanta = session('id_planta');
        $areas = AreaEmpresa::where('id_planta', $idPlanta)->get();
        return response()->json($areas);
    }

    public function getPersonal(Request $request)
    {
        $idPlanta = session('id_planta');
        $planta = Planta::find($idPlanta)->denominacion_planta;
        $personal = Empleado::where('sede', 'like', "%$planta%")->where('categoria', 'OBRERO')->where('status', 'ACTIVO')->get();
        return response()->json($personal);
    }

    public function getAlmacenDestino(Request $request)
    {
        $idPlanta = session('id_planta');
        $planta = Planta::find($idPlanta)->denominacion_planta;
        $lugares = Lugares::where('planta', 'like', "%$planta%")->where('clasificacion', 'ALMACENES TEMPORALES')->get();
        return response()->json($lugares);
    }
}
