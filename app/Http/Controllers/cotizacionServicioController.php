<?php

namespace App\Http\Controllers;

use App\Models\CotizacionServicio;
use Illuminate\Http\Request;

class cotizacionServicioController extends Controller
{
    public function get($id)
    {
        return response()->json(CotizacionServicio::where('id_cotizacion', $id)->get());
    }

    public function actualizarEstado(Request $request)
    {
        $id = $request->input('id');
        $estado = $request->input('estado');

        // Actualizar el estado en la base de datos
        $personal = CotizacionServicio::find($id); // Ajusta el modelo según tu caso
        $personal->estado = $estado;
        $personal->save();

        return response()->json(['success' => true]);
    }

    public function actualizarCosto(Request $request)
    {
        $id = $request->input('id');
        $costo = $request->input('costo');

        // Actualizar el estado en la base de datos
        $personal = CotizacionServicio::find($id); // Ajusta el modelo según tu caso
        $personal->costo = $costo;
        $personal->save();

        return response()->json(['success' => true]);
    }
}
