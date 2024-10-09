<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\OrdenTrabajo;
use Illuminate\Http\Request;

class OrdenTrabajoController extends Controller
{

    public function getDetalleOrden(Request $request)
    {
        $codigo = $this->getCodigoOrden();
        $cotizacion = Cotizacion::find($request->id);
        return response()->json(["codigo" => $codigo, "cotizacion" => $cotizacion]);
    }

    public function getCodigoOrden()
    {
        // Obtener la última cotización
        $lastCotizacion = OrdenTrabajo::orderBy('id', 'desc')->first();

        // Inicializar el número de la cotización
        $nextNumber = 1; // Por defecto es 1

        // Si existe una cotización anterior, extraemos el número
        if ($lastCotizacion) {
            // Usar una expresión regular para obtener el número antes del guion
            preg_match('/(\d+)-/', $lastCotizacion->cotizacion_numero, $matches);

            // Si se encontró un número, incrementamos
            if (isset($matches[1])) {
                $nextNumber = intval($matches[1]) + 1;
            }
        }

        // Obtener el año actual
        $currentYear = date('Y');

        // Formatear el código en el formato deseado
        return str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '-' . $currentYear;
    }
}
