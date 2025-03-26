<?php

namespace App\Http\Controllers;

use App\Models\CotizacionServicio;
use App\Models\Empleado;
use App\Models\EmpresaGlobal;
use App\Models\OrdenPersonal;
use App\Models\OrdenTrabajo;
use App\Models\Planta;
use App\Models\Servicio;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class OrdenTrabajoOpController extends Controller
{
    public function index()
    {
        $empresas = EmpresaGlobal::all();
        return view('modules.cotizacion.orden-trabajo-op', compact('empresas'));
    }

    public function getAll(Request $request)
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
            $query = OrdenTrabajo::with(['cotizacion'])
                ->where('id', $ordenePersonal->id_orden);

            // Filtro de Empresa (si existe en la request)
            if ($request->filled('empresa')) {
                $query->whereHas('cotizacion', function ($q) use ($request) {
                    $q->where('empresa_compania', $request->empresa);
                });
            }

            // Filtro de Estado (si existe en la request)
            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
            }

            $orden = $query->first();

            if ($orden) {
                $orden->idPersonal = $ordenePersonal->id_personal;
                $orden->estadoPersonal = $ordenePersonal->firmado;
                $servicio = Servicio::find($orden->id_servicio);
                $coti_servicio = CotizacionServicio::find($servicio->id_servicio_coti);
                $supervisor = Empleado::find($ordenePersonal->id_personal);
                $ordenes[] = ["orden" => $orden, "cotiServicio" => $coti_servicio, 'supervisor' => $supervisor];
            }
        }
        return response()->json($ordenes);
    }

    public function changeEstadoOrden(Request $request)
    {
        // Validar la existencia de la orden
        $orden = OrdenTrabajo::find($request->id);
        if (!$orden) {
            return response()->json(['error' => 'Orden no encontrada'], 404);
        }

        // Buscar el servicio relacionado y actualizar su estado si existe
        $servicio = Servicio::where('id_cotizacion', $request->idCoti)->first();
        if ($servicio) {
            $servicio->update(['estado' => 3]);
        }

        // Buscar el registro correcto en OrdenPersonal (asegurando que sea de la misma orden)
        $ordenPersonal = OrdenPersonal::where('id_orden', $request->id)
            ->where('id_personal', $request->idPersonal)
            ->first();

        if (!$ordenPersonal) {
            return response()->json(['error' => 'Personal no encontrado en la orden'], 404);
        }

        // Marcar como firmado
        $ordenPersonal->update(['firmado' => 2]); // Se asigna directamente el estado de firmado

        // Verificar si todos los empleados han firmado la orden
        $todosFirmados = OrdenPersonal::where('id_orden', $request->id)
            ->where('firmado', '!=', 2)
            ->doesntExist(); // Si no hay ninguno que NO haya firmado, todos han firmado

        if ($todosFirmados) {
            $orden->update(['estado' => 2]); // Se actualiza la orden solo si todos han firmado
        }

        // Guardar la firma del empleado si se proporciona
        if ($request->filled('firma')) {
            $empleado = Empleado::find($ordenPersonal->id_personal);
            if ($empleado) {
                // Procesar la imagen de la firma
                $firmaBase64 = str_replace(['data:image/png;base64,', ' '], ['', '+'], $request->firma);
                $firmaImagen = base64_decode($firmaBase64);

                $nombreArchivo = 'firma_' . $orden->id . '_' . time() . '.png';
                $ruta = "public/firmas/$nombreArchivo";

                Storage::put($ruta, $firmaImagen); // Guardar la imagen en storage

                // Guardar la ruta en la BD
                $empleado->update(['firma' => 'storage/firmas/' . $nombreArchivo]);
            }
        }

        return response()->json(['success' => 'Orden firmada correctamente'], 200);
    }

    public function saveFirma(Request $request)
    {
        $orden = OrdenTrabajo::where('id_cotizacion', $request->idCoti)->where('id_servicio', $request->id)->first();
        $empleado = Empleado::find($orden->supervisor_responsable);
        if ($empleado) {
            $orden->firmado = 1;
            $orden->save();
            // Procesar la imagen de la firma
            $firmaBase64 = str_replace(['data:image/png;base64,', ' '], ['', '+'], $request->firma);
            $firmaImagen = base64_decode($firmaBase64);

            $nombreArchivo = 'firma_' . $orden->id . '_' . time() . '.png';
            $ruta = "public/firmas/$nombreArchivo";

            Storage::put($ruta, $firmaImagen); // Guardar la imagen en storage

            // Guardar la ruta en la BD
            $empleado->update(['firma' => 'storage/firmas/' . $nombreArchivo]);
        }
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
            $orden->estadoPersonal = $ordenePersonal->firmado;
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

    public function obtenerFirma(Request $request)
    {
        $ordenPersonal = Empleado::where('id', $request->idPersonal)
            ->first();
        return response()->json([
            'firma' => $ordenPersonal ? $ordenPersonal->firma : null
        ]);
    }
}
