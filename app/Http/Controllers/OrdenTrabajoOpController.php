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
use Illuminate\Support\Facades\Storage;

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
        // Buscar la orden de trabajo
        $orden = OrdenTrabajo::find($request->id);
        if (!$orden) {
            return response()->json(['error' => 'Orden no encontrada'], 404);
        }

        $orden->estado = $request->estado;

        // Guardar la firma en Storage


        $orden->save();

        // Buscar y actualizar el servicio relacionado
        $servicio = Servicio::where('id_cotizacion', $request->idCoti)->first();
        if ($servicio) {
            $servicio->estado = 3;
            $servicio->save();
        }

        // Buscar y actualizar el orden personal
        $ordenPersonal = OrdenPersonal::where('id_personal', $request->idPersonal)->first();
        if ($ordenPersonal) {
            $empleado = Empleado::find($ordenPersonal->id_personal);
            if ($request->firma) {
                $firmaBase64 = $request->firma;
                $firmaBase64 = str_replace('data:image/png;base64,', '', $firmaBase64);
                $firmaBase64 = str_replace(' ', '+', $firmaBase64);
                $firmaImagen = base64_decode($firmaBase64);

                $nombreArchivo = 'firma_' . $orden->id . '_' . time() . '.png';
                $ruta = 'public/firmas/' . $nombreArchivo; // Ruta en storage

                Storage::put($ruta, $firmaImagen); // Guardar la imagen en storage

                // Guardar la ruta de la firma en la BD
                $empleado->firma = 'storage/firmas/' . $nombreArchivo;
            }
            $empleado->save();
        }

        return response()->json(['success' => 'Orden firmada correctamente'], 200);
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
            $orden->idPersonal = $ordenePersonal->id_personal;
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
        $eventos = $datos->map(function ($item) {
            return [
                'title' => $item['cotiServicio']->nombre ?? 'Sin nombre', // Evita posibles errores de datos nulos
                'start' => $item['orden']->fecha_ejecucion ?? 'Sin fecha'
            ];
        });
        return response()->json($eventos);
    }
}
