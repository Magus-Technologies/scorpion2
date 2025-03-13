<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\OrdenPersonal;
use App\Models\OrdenTrabajo;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;


class PDFController extends Controller
{
    public function generarOrdenTrabajo($id)
    {
        $dompdf = new Dompdf();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // Si usas imágenes externas
        $dompdf->setOptions($options);

        $serivicio = Servicio::with(['cotizacion', 'propuestasEconomicas', 'servicio'])->where('id', $id)->first();

        $orden = OrdenTrabajo::with([
            'peligros.peligro',
            'peligros.peligro.riesgos.controlEliminacion',
            'peligros.peligro.riesgos.controlSustitucion',
            'peligros.peligro.riesgos.controlIngenieria',
            'peligros.peligro.riesgos.controlAdministrativo',
            'peligros.peligro.riesgos.controlEpp',
            'personal.personal',
            'puntosAcopio.puntoAcopio',
            'vehiculo'
        ])->where('id_servicio', $id)->first();

        $supervisor = Empleado::find($orden->supervisor_responsable);
        $lider = Empleado::find($orden->lider_activdad);

        $personalIds = OrdenPersonal::where('id_orden', $orden->id)->pluck('id_personal');
        $operarios = Empleado::whereIn('id', $personalIds)->get();

        foreach ($orden->peligros as $peligro) {
            $peligros = $peligro->peligro->riesgos[0];
            $eliminacion = $peligros->controlEliminacion->nombre ?? '';
            $sustitucion = $peligros->controlSustitucion->nombre ?? '';
            $ingenieria = $peligros->controlIngenieria->nombre ?? '';
            $administrativo = $peligros->controlAdministrativo->nombr ?? '';
            $epp = $peligros->controlEpp->nombre ?? '';
        }
        $data = [
            'servicio' => $serivicio,
            'orden' => $orden,
            'supervisor' => $supervisor,
            'lider' => $lider,
            'operarios' => $operarios
        ];

        // Cargar HTML con vista Blade
        $html = view('reportes.orden_trabajo', $data)->render();
        $dompdf->loadHtml($html);

        // Configurar tamaño y orientación (A4 horizontal)
        $dompdf->setPaper('A4', 'landscape');

        // Renderizar PDF
        $dompdf->render();

        // Mostrar en el navegador SIN descargar
        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf');
    }
}
