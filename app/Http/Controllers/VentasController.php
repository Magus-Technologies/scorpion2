<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\DocumentoEmpresa;
use App\Models\EmpresaGlobal;
use App\Models\PropuestaEconomica;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class VentasController extends Controller
{
    public function index()
    {
        $ventas = Cotizacion::where('estado', '!=', 1)->get();
        return view('modules.cotizacion.ventas', $ventas);
    }

    public function cargarVenta($id)
    {
        $cotizacion = Cotizacion::find($id);
        $propuesta = PropuestaEconomica::where('id_cotizacion', $id)->first();
        $servicios = CotizacionServicio::where('id_cotizacion', $id)->where('estado', 1)->get();
        $empresa = EmpresaGlobal::where('razon_social', $cotizacion->empresa_compania)->first();
        $tipo = $propuesta->tipo_doc == 'Factura'  ? 2 : 1;
        $documento = DocumentoEmpresa::where('id_tido', $tipo)->first();
        return view('modules.cotizacion.cargar_venta', compact('id', 'servicios', 'cotizacion', 'propuesta', 'empresa', 'documento'));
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
}
