<?php

namespace App\Http\Controllers;

use App\Mail\PropuestaMail;
use App\Models\Cotizacion;
use App\Models\CotizacionServicio;
use App\Models\EmpresaGlobal;
use App\Models\Organizacion;
use App\Models\PropuestaEconomica;
use App\Models\ServicioEmpresa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PropuestaController extends Controller
{
    public function index()
    {
        $organizaciones = Organizacion::all();
        $empresas = EmpresaGlobal::all();
        $servicios = ServicioEmpresa::all();
        return view('modules.cotizacion.propuesta', compact('empresas', 'servicios', 'organizaciones'));
    }

    public function getAll(Request $request)
    {
        // Cambia a leftJoin para incluir todas las cotizaciones
        $query = Cotizacion::select(
            'cotizaciones.id',
            'cotizaciones.cotizacion_numero',
            'cotizaciones.empresa_compania',
            'cotizaciones.planta_instalacion',
            'cotizaciones.created_at as fecha_solicitud',
            'propuesta_economica.created_at as fecha_atencion',
            'cotizaciones.estado',
            'propuesta_economica.costo_total',
            'propuesta_economica.id as propuestaId',
            'cotizacion_servicio.nombre as servicio_cotizar' // Agrega los campos de cotizacion_servicio
        )
            ->leftJoin('propuesta_economica', 'propuesta_economica.id_cotizacion', '=', 'cotizaciones.id')
            ->leftJoin('cotizacion_servicio', 'cotizacion_servicio.id_cotizacion', '=', 'cotizaciones.id');

        // Filtros según los parámetros del request
        if ($request->empresa) {
            $query->where('cotizaciones.empresa_compania', $request->empresa);
        }

        if ($request->estado) {
            $query->where('cotizaciones.estado', $request->estado);
        }

        // Verificar si el rango de fechas está presente y tiene el formato esperado
        if ($request->fecha_range) {
            $fechas = explode(' to ', $request->fecha_range);

            if (count($fechas) === 2) {
                try {
                    $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[1]))->endOfDay();
                    $query->whereBetween('cotizaciones.created_at', [$startDate, $endDate]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Formato de fecha inválido'], 400);
                }
            } else {
                try {
                    $singleDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechas[0]))->startOfDay();
                    $query->whereDate('cotizaciones.created_at', $singleDate);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Formato de fecha inválido'], 400);
                }
            }
        }

        if (session('id_rol') !== 1) {
            $query->where('cotizaciones.asignar_tarea_a', session('nombre'));
        }

        $query->groupBy('cotizaciones.id');

        // Obtener las cotizaciones
        $cotizaciones = $query->get();

        // Formatear las cotizaciones
        $cotizaciones = $cotizaciones->map(function ($cotizacion) {
            return [
                'id' => $cotizacion->id,
                'propuestaId' => $cotizacion->propuestaId,
                'cotizacion_numero' => $cotizacion->cotizacion_numero,
                'empresa_compania' => $cotizacion->empresa_compania,
                'servicio_cotizar' => $cotizacion->servicio_cotizar,
                'fecha_solicitud' => \Carbon\Carbon::parse($cotizacion->fecha_solicitud)->format('d/m/Y'), // Asegúrate de que sea un objeto Carbon
                'fecha_atencion' => $cotizacion->fecha_atencion ? \Carbon\Carbon::parse($cotizacion->fecha_atencion)->format('d/m/Y') : null, // Manejo de fecha_atencion
                'estado' => $cotizacion->estado,
                'costo_total' => $cotizacion->costo_total,
                'planta_instalacion' => $cotizacion->planta_instalacion,
            ];
        });

        return response()->json($cotizaciones);
    }

    public function getCotizacion($id)
    {
        // Obtener la última cotización
        $cotizacion = Cotizacion::with(['servicios'])->find($id);

        return response()->json($cotizacion);
    }


    public function store(Request $request)
    {
        $propuesta = PropuestaEconomica::create($request->except(['cotizacion_numero', 'empresa_compania', 'planta_instalacion', 'contacto', 'correo', 'propuesta_pdf', 'servicios']));

        if ($request->hasFile('propuesta_pdf')) {
            // Guardar la imagen en la carpeta 'puntos_acopio' dentro del disco 'custom_public'
            $imagePath = $request->file('propuesta_pdf')->store('propuesta', 'custom_public');

            // Actualizar el registro con la ruta de la imagen
            $propuesta->update(['propuesta_pdf' => $imagePath]);
        }

        $servicios = json_decode($request->servicios);
        if ($servicios) {
            foreach ($servicios as $servicio) {
                // Buscar el servicio por su ID
                $serv = CotizacionServicio::where('id', $servicio->id)->first();
        
                if ($serv) {
                    // Actualizar la descripción y el costo
                    $serv->descripcion = $servicio->detalle;
                    $serv->costo = $servicio->costo;
        
                    // Guardar los cambios
                    $serv->save();
                }
            }
        }

        return response()->json($propuesta);
    }

    public function show($id)
    {
        $residuo = Cotizacion::with('propuestasEconomicas', 'servicios')->findOrFail($id);
        return response()->json($residuo);
    }

    public function update(Request $request, $id)
    {
        $propuesta = PropuestaEconomica::where('id_cotizacion', $id)->first();

        $propuesta->update($request->except(['cotizacion_numero', 'empresa_compania', 'planta_instalacion', 'contacto', 'correo', 'propuesta_pdf', 'servicios']));

        $servicios = json_decode($request->servicios);
        if ($servicios) {
            foreach ($servicios as $servicio) {
                // Buscar el servicio por su ID
                $serv = CotizacionServicio::where('id', $servicio->id)->first();
        
                if ($serv) {
                    // Actualizar la descripción y el costo
                    $serv->descripcion = $servicio->detalle;
                    $serv->costo = $servicio->costo;
        
                    // Guardar los cambios
                    $serv->save();
                }
            }
        }

        if ($request->hasFile('propuesta_pdf')) {
            // Guardar la imagen en la carpeta 'puntos_acopio' dentro del disco 'custom_public'
            $imagePath = $request->file('propuesta_pdf')->store('propuesta', 'custom_public');

            // Actualizar el registro con la ruta de la imagen
            $propuesta->update(['propuesta_pdf' => $imagePath]);
        }
        return response()->json($propuesta);
    }

    public function destroy($id)
    {
        $residuo = Cotizacion::findOrFail($id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function sendPropuesta(Request $request)
    {
        // Valida el correo electrónico
        $request->validate([
            'correo' => 'required|email',
            'cotizacion_id' => 'required|exists:cotizaciones,id',
        ]);

        $cotizacion = Cotizacion::with('propuestasEconomicas', 'servicios')->findOrFail($request->cotizacion_id);
        $propuesta = $cotizacion->propuestasEconomicas->first();

        if (!$propuesta) {
            $propuesta = PropuestaEconomica::create([
                'id_cotizacion' => $request->cotizacion_id,
                'tipo_doc' => $request->tipo_doc,
                'condicion_pago' => $request->condicion_pago,
                'moneda' => $request->moneda,
                'tipo_cambio' => $request->tipo_cambio,
                'igv' => $request->igv,
                'costo_unitario' => $request->costo_unitario,
                'costo_total' => $request->costo_total,
            ]);

            if ($request->hasFile('propuesta_pdf')) {
                // Guardar la imagen en la carpeta 'propuesta' dentro del disco 'custom_public'
                $imagePath = $request->file('propuesta_pdf')->store('propuesta', 'custom_public');

                // Actualizar el registro con la ruta de la imagen
                $propuesta->update(['propuesta_pdf' => $imagePath]);
            }
        } else {
            // Actualizar la propuesta existente
            $propuesta->update([
                'tipo_doc' => $request->tipo_doc,
                'condicion_pago' => $request->condicion_pago,
                'moneda' => $request->moneda,
                'tipo_cambio' => $request->tipo_cambio,
                'igv' => $request->igv,
                'costo_unitario' => $request->costo_unitario,
                'costo_total' => $request->costo_total,
            ]);

            if ($request->hasFile('propuesta_pdf')) {
                // Guardar la nueva imagen en la carpeta 'propuesta' dentro del disco 'custom_public'
                $imagePath = $request->file('propuesta_pdf')->store('propuesta', 'custom_public');

                // Actualizar el registro con la nueva ruta de la imagen
                $propuesta->update(['propuesta_pdf' => $imagePath]);
            }
        }

        $servicios = json_decode($request->servicios);
        if ($servicios) {
            foreach ($servicios as $servicio) {
                // Buscar el servicio por su ID
                $serv = CotizacionServicio::where('id', $servicio->id)->first();
        
                if ($serv) {
                    // Actualizar la descripción y el costo
                    $serv->descripcion = $servicio->detalle;
                    $serv->costo = $servicio->costo;
        
                    // Guardar los cambios
                    $serv->save();
                }
            }
        }
        $data = [
            'cotizacion_numero' => $cotizacion->cotizacion_numero,
            'empresa_compania' => $cotizacion->empresa_compania,
            'contacto' => $cotizacion->contacto,
            'planta' => $cotizacion->planta_instalacion,
            'tipo_documento' => $propuesta->tipo_doc,
            'condiciones_pago' => $propuesta->condicion_pago,
            'moneda' => $propuesta->moneda,
            'tipo_cambio' => $propuesta->tipo_cambio,
            'fecha_emision' => $propuesta->fecha_emision,
            'igv' => $propuesta->igv,
            'servicios' => $servicios,
            'costo_unitario' => $propuesta->costo_unitario,
            'igv_total' => $propuesta->costo_total - $propuesta->costo_unitario,
            'costo_total' => $propuesta->costo_total,
            'pdf_link' => env('APP_URL') . '/storage/' . $propuesta->propuesta_pdf,
        ];
        // Enviar el correo
        Mail::to($request->correo)->send(new PropuestaMail($data));

        $cotizacion = Cotizacion::find($request->cotizacion_id);
        $cotizacion->estado = 2;
        $cotizacion->save();

        return response()->json(['message' => 'Correo enviado con éxito']);
    }
}
