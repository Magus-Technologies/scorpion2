<?php

namespace App\Http\Controllers;

use App\Models\CotizacionServicio;
use App\Models\Empleado;
use App\Models\OrdenPersonal;
use App\Models\OrdenTrabajo;
use App\Models\Servicio;
use App\Models\Usuario;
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
        $ordenes = $this->getOrdenes();
        return response()->json($ordenes);
    }

    public function changeEstadoOrden(Request $request)
    {
        $orden = OrdenTrabajo::find($request->id);
        $orden->estado = $request->estado;
        $orden->save();

        $servicio = Servicio::where('id_cotizacion', $request->idCoti)->first();
        $servicio->estado = 3;
        $servicio->save();
    }

    private function getOrdenes()
    {
        if (session('id_rol') !== 1) {
            $id_usuario = session('usuario_id');
            $usuario = Usuario::find($id_usuario);
            $empleado = Empleado::where('nombre_completo', $usuario->nombre)->first();
            $ordenesPersonal = OrdenPersonal::where('id_personal', $empleado->id)->get();
        } else {
            $ordenesPersonal = OrdenPersonal::all();
        }
        $ordenes = [];
        foreach ($ordenesPersonal as $ordenePersonal) {
            $orden = OrdenTrabajo::with(['cotizacion'])
                ->where('id', $ordenePersonal->id_orden)
                ->first();
            $servicio = Servicio::find($orden->id_servicio);
            $coti_servicio = CotizacionServicio::find($servicio->id_servicio_coti);
            $supervisor = Empleado::find($orden->supervisor_responsable);
            $ordenes[] = ["orden" => $orden, "cotiServicio" => $coti_servicio, 'supervisor' => $supervisor];
        }
        return $ordenes;
    }

    public function obtenerEventos()
    {
        $datos = collect($this->getOrdenes());
        $eventos = $datos->map(function($item) {
            return [
                'title' => $item['cotiServicio']->nombre ?? 'Sin nombre', // Evita posibles errores de datos nulos
                'start' => $item['orden']->fecha_ejecucion ?? 'Sin fecha'
            ];
        });
        return response()->json($eventos);
    }
}
