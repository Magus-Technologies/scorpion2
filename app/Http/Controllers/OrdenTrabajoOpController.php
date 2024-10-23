<?php

namespace App\Http\Controllers;

use App\Models\CotizacionServicio;
use App\Models\OrdenPersonal;
use App\Models\OrdenTrabajo;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OrdenTrabajoOpController extends Controller
{
    public function index()
    {
        return view('modules.cotizacion.orden-trabajo-op');
    }

    public function getAll()
    {
        $id_usuario = session('usuario_id');
        $ordenesPersonal = OrdenPersonal::where('id_personal', $id_usuario)->get();
        $ordenes = [];
        foreach ($ordenesPersonal as $ordenePersonal) {
            $orden = OrdenTrabajo::with(['supervisor', 'cotizacion'])
                ->where('id', $ordenePersonal->id_orden)
                ->first();
            $servicio = Servicio::find($orden->id_servicio);
            $coti_servicio = CotizacionServicio::find($servicio->id_servicio_coti);
            $ordenes[] = ["orden" => $orden, "cotiServicio" => $coti_servicio];
        }
        return response()->json($ordenes);
    }

    public function changeEstadoOrden(Request $request)
    {
        $orden = OrdenTrabajo::find($request->id);
        $orden->estado = $request->estado;
        $orden->save();
    }
}
