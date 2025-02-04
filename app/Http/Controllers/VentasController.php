<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\DocumentoEmpresa;
use App\Models\Empresa;
use App\Models\EmpresaGlobal;
use App\Models\PropuestaEconomica;
use App\Models\Venta;
use App\Models\ViewVenta;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class VentasController extends Controller
{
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
        $tipo = $propuesta->tipo_doc == 'Factura'  ? 2 : 1;
        $documento = DocumentoEmpresa::where('id_tido', $tipo)->first();
        return view('modules.cotizacion.cargar_venta', compact('id', 'servicios', 'cotizacion', 'propuesta', 'empresa', 'documento'));
    }

    public function saveVenta(Request $request)
    {
        [$cotizacion, $propuesta, $servicios, $empresa, $documento, $tipo] = $this->getInfoVenta($request->id);
        $documento = DocumentoEmpresa::where('id_tido', $tipo)->first();
        Venta::updateOrCreate(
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
        return response()->json(['message' => 'Venta guardada correctamente']);
    }

    public function pdfVenta($id)
    {
        $logoPath = public_path('images/scorpion.png');
        $logoPath = base64_encode(file_get_contents($logoPath));

        $cotizacion = Cotizacion::find($id);
        $propuesta = PropuestaEconomica::where('id_cotizacion', $id)->first();
        $servicios = CotizacionServicio::where('id_cotizacion', $id)->where('estado', 1)->get();
        $empresa = EmpresaGlobal::where('razon_social', $cotizacion->empresa_compania)->first();
        $tipo = $propuesta->tipo_doc == 'Factura'  ? 2 : 1;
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

        // El PDF se mostrará en una nueva pestaña del navegador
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
}
