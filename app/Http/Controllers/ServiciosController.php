<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\Empleado;
use App\Models\Planta;
use App\Models\Servicio;
use App\Models\Usuario;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Svg\Tag\Rect;

class ServiciosController extends Controller
{
    public function index()
    {
        $supervisores = Usuario::with(['rol', 'planta'])->where('planta',  Session::get('id_planta'))->get();
        $planta = Planta::find(Session::get('id_planta'));
        $vehiculos = Vehiculo::where('ubicacion', $planta->denominacion_planta)->get();
        return view('modules.cotizacion.servicios', compact('supervisores', 'vehiculos'));
    }

    public function getAll()
    {
        return response()->json(Cotizacion::with(['propuestasEconomicas', 'servicio'])->where('estado', 3)->get());
    }

    public function store(Request $request)
    {
        Servicio::create($request->all());
    }

    public function show($id)
    {
        $servicio = Cotizacion::with(['propuestasEconomicas', 'servicio'])->where('estado', 3)->where('id', $id)->first();
        $empleados = Empleado::where('sede', $servicio->planta_instalacion)->get();
        return response()->json(["servicio" => $servicio, 'empleados' => $empleados]);
    }

    public function showCotizacion($id)
    {
        $cotizacion = Cotizacion::findOrFail($id);
        $empleados = Empleado::where('sede', $cotizacion->planta_instalacion)->get();

        return response()->json(["cotizacion" => $cotizacion, 'empleados' => $empleados]);
    }

    public function destroy($id)
    {
        $sucursal = Servicio::findOrFail($id);
        $sucursal->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }
}
