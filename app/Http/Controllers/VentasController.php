<?php

namespace App\Http\Controllers;

use App\Jobs\EnviarDocumentoSunatJob;
use App\Mail\EnviarDocumentoVenta;
use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\DocumentoEmpresa;
use App\Models\EmpresaGlobal;
use App\Models\PropuestaEconomica;
use App\Models\Venta;
use App\Models\VentaSunat;
use App\Models\ViewVenta;
use App\Services\Sunat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VentasController extends Controller
{
    protected $sunatService;

    public function __construct(Sunat $sunatService)
    {
        $this->sunatService = $sunatService;
    }

    public function index()
    {
        $ventas = Cotizacion::where('estado', '!=', 1)->get();
        return view('modules.cotizacion.ventas', $ventas);
    }

    public function cargarVenta($id, $edit = false)
    {
        if (!$edit) {
            if (Venta::where('id_coti', $id)->exists()) {
                return redirect()->route('ventas.list');
            }
        }

        $cotizacion = Cotizacion::find($id);
        $propuesta = PropuestaEconomica::where('id_cotizacion', $id)->first();
        $servicios = CotizacionServicio::where('id_cotizacion', $id)->where('estado', 1)->get();
        $empresa = EmpresaGlobal::where('razon_social', $cotizacion->empresa_compania)->first();

        if (!$empresa) {
            return response()->json(['status' => 'error', 'message' => 'Falta registrar la empresa en el sistema.']);
        }

        $tipo = $propuesta->tipo_doc == 'Factura'  ? 2 : 1;
        $documento = DocumentoEmpresa::where('id_tido', $tipo)->first();

        return view('modules.cotizacion.cargar_venta', compact('id', 'servicios', 'cotizacion', 'propuesta', 'empresa', 'documento'));
    }

    public function verificarEmpresa($id)
    {
        $cotizacion = Cotizacion::find($id);
        $empresa = EmpresaGlobal::where('razon_social', $cotizacion->empresa_compania)->first();

        if (!$empresa) {
            return response()->json(['status' => 'error', 'message' => 'Falta registrar la empresa en el sistema.']);
        }

        return response()->json(['status' => 'ok']);
    }


    public function saveVenta(Request $request)
    {
        [$cotizacion, $propuesta, $servicios, $empresa, $documento, $tipo] = $this->getInfoVenta($request->id);
        $documento = DocumentoEmpresa::where('id_tido', $tipo)->first();
        $venta = Venta::updateOrCreate(
            ['id_coti' => $request->id],
            [
                'id_tido' => $tipo,
                'id_tipo_pago' => $propuesta->condicion_pago == "Al contado" ? 1 : 2,
                'fecha_emision' => $request->fecha_emision,
                'fecha_vencimiento' => $request->fecha_vencimiento,
                'dias_pagos' => '',
                'direccion' => $empresa->direccion,
                'serie' => $documento->serie,
                'numero' => agregarCerosIzquierda($documento->numero, 4),
                'id_cliente' => $empresa->id_organizacion,
                'total' => $propuesta->costo_total,
                'estado' => 1,
                'enviado_sunat' => 0,
                'id_empresa' => $empresa->id_organizacion,
                'sucursal' => $empresa->id_organizacion,
                'apli_igv' => 1,
                'observacion' => '',
                'igv' => $propuesta->igv,
                'medoto_pago_id' => $request->metodoPago,
                'pagado' => 1,
                'moneda' => 1,
                'cm_tc' => '',
                'id_coti' => $request->id,
            ]
        );

        $documento->numero += 1;
        $documento->save();
        if (!$venta->enviado_sunat) {
            $response = $this->generarXmlSunat($venta->id_venta);
            $responseArray = json_decode($response, true);
            if (isset($responseArray['estado']) && $responseArray['estado'] && isset($responseArray['data'])) {
                $data = $responseArray['data'];
                $folderPath = public_path('xml_sunat');
                if (!file_exists($folderPath)) {
                    mkdir($folderPath, 0777, true); // Crea la carpeta con permisos adecuados
                }
                // Crear el nombre del archivo
                $fileName = $data['nombre_archivo'] . '.xml'; // Usamos el nombre del archivo que viene en la respuesta
                $filePath = $folderPath . '/' . $fileName;
                // Si el archivo existe, agregar el contenido al final. Si no, crear el archivo
                if (file_exists($filePath)) {
                    // Agregar contenido al final del archivo
                    file_put_contents($filePath, $data['contenido_xml'], FILE_APPEND);
                } else {
                    // Crear el archivo y agregar el contenido
                    file_put_contents($filePath, $data['contenido_xml']);
                }
                VentaSunat::create([
                    'id_venta'   => $venta->id_venta,
                    'hash'       => $data['hash'] ?? '-',
                    'nombre_xml' => $data['nombre_archivo'] ?? null,
                    'qr_data' => $data['qr_info'] ?? null,
                    'content_xml' => $data['contenido_xml'] ?? null,
                ]);
            }
        }


        return response()->json(['message' => 'Venta guardada correctamente']);
    }

    public function pdfVenta($id, $saveOnly = false)
    {
        $logoPath = public_path('images/scorpion.png');
        $logoPath = base64_encode(file_get_contents($logoPath));

        $cotizacion = Cotizacion::find($id);
        $propuesta = PropuestaEconomica::where('id_cotizacion', $id)->first();
        $servicios = CotizacionServicio::where('id_cotizacion', $id)->where('estado', 1)->get();
        $empresa = EmpresaGlobal::where('razon_social', $cotizacion->empresa_compania)->first();
        $tipo = $propuesta->tipo_doc == 'Factura' ? 2 : 1;
        $documento = DocumentoEmpresa::where('id_tido', $tipo)->first();

        $data = [
            'title' => 'Boleta de Pago',
            'date' => date('m/d/Y'),
            'logo' => 'data:image/png;base64,' . $logoPath,
            'empresa' => $empresa,
            'propuesta' => $propuesta,
            'servicios' => $servicios,
            'documento' => $documento,
        ];

        $pdf = Pdf::loadView('template.documentoventa', $data);

        if ($saveOnly) {
            if (!file_exists(public_path('ventas/pdf'))) {
                mkdir(public_path('ventas/pdf'), 0777, true);
            }
            $pdfPath = public_path("ventas/pdf/venta_{$id}.pdf");
            $pdf->save($pdfPath);
            return $pdfPath;
        }

        // Devolver el PDF en el navegador
        return $pdf->stream('boleta-pago.pdf');
    }


    private function getInfoVenta($id)
    {
        $cotizacion = Cotizacion::find($id);
        $propuesta = PropuestaEconomica::where('id_cotizacion', $id)->first();
        $servicios = CotizacionServicio::where('id_cotizacion', $id)->where('estado', 1)->get();
        $empresa = EmpresaGlobal::where('razon_social', $cotizacion->empresa_compania)->first();
        $tipo = $propuesta->tipo_doc == 'Factura'  ? 2 : 1;
        $documento = DocumentoEmpresa::where('id_tido', $tipo)->first();
        return [$cotizacion, $propuesta, $servicios, $empresa, $documento, $tipo];
    }

    public function list()
    {
        return view('modules.cotizacion.ventas-list');
    }

    public function getAll()
    {
        $ventas = ViewVenta::all();
        return response()->json($ventas);
    }

    public function getDetalle($id)
    {
        $ventas = venta::where('id_venta', $id)->first();
        $detalle = CotizacionServicio::where('id_cotizacion', $ventas->id_coti)->get();
        $cliente = EmpresaGlobal::where('id', $ventas->id_cliente)->first();
        return response()->json(["venta" => $ventas, "detalle" => $detalle, "cliente" => $cliente]);
    }

    public function enviarEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'id' => 'required|integer'
        ]);

        $idVenta = $request->id;
        $email = $request->email;

        // Generar y obtener la ruta del PDF
        $pdfPath = $this->pdfVenta($idVenta, true);

        // Verificar que el archivo se generó correctamente
        if (!file_exists($pdfPath)) {
            return response()->json(['error' => 'El archivo PDF no se generó correctamente.'], 500);
        }

        $mensaje = "Por la presente, le hacemos llegar nuestros saludos cordiales y agradecemos su preferencia por nuestros servicios. 
        Enseguida, ponemos a su disposición el documento de venta para su consideración.";

        $link = env('APP_URL') . "/ventas/pdf/$idVenta";

        // Enviar el correo con el PDF adjunto
        Mail::to($email)->send(new EnviarDocumentoVenta($mensaje, $link));

        // Eliminar el archivo después de enviarlo
        unlink($pdfPath);

        return response()->json(['success' => 'Correo enviado correctamente y archivo eliminado.']);
    }

    public function generarXmlSunat($id)
    {
        $venta = Venta::where('id_venta', $id)->first();

        if (!$venta) {
            return response()->json(['error' => 'Venta no encontrada.'], 404);
        }

        $cliente = EmpresaGlobal::find($venta->id_cliente);
        $productos = CotizacionServicio::where('id_cotizacion', $venta->id_coti)->get();
        $costo_unitario = PropuestaEconomica::where('id_cotizacion', $venta->id_coti)->first()->costo_unitario;
        $json  = formatJsonXml($venta, $cliente, $productos, $costo_unitario);
        $response = $this->sunatService->getXmlSunat($json);
        return $response;
    }

    public function sendDocumentoSunat()
    {
        $ventas = Venta::where('enviado_sunat', 0)->get();
        foreach ($ventas as $venta) {
            // EnviarDocumentoSunatJob::dispatch($venta);
            $ventaSunat = VentaSunat::where('id_venta', $venta->id_venta)->first();
            $nombreDocumento = $ventaSunat->nombre_xml;
            $xml = $ventaSunat->content_xml;
            $json = formatJsonFacturaBoleta($nombreDocumento, $xml);
            $response = $this->sunatService->sendDocumentoBoletaFactura($json);
            $data = json_decode($response);

            // Crear carpeta si no existe
            $rutaCarpeta = public_path('cdrs');
            if (!file_exists($rutaCarpeta)) {
                mkdir($rutaCarpeta, 0777, true);
            }

            // Guardar el CDR
            $rutaArchivo = $rutaCarpeta . '/' . $data->nombre;
            file_put_contents($rutaArchivo, utf8_decode($data->cdr));

            // Actualizar estado
            $venta->update(['enviado_sunat' => 1]);
        }
        return response()->json(['status' => 'Jobs dispatched successfully']);
    }
}
