<?php

namespace App\Http\Controllers;

use App\Models\TipoAsistencia;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function index()
    {
        return view('modules.asistencia.configuracion');
    }

    public function getTipoAsistencia(Request $request)
    {

        $asistencias = TipoAsistencia::all();

        return response()->json($asistencias);
    }

    public function storeAsistencia(Request $request)
    {
        try {
            TipoAsistencia::create([
                'nombre' => $request->nombre,
                'abreviatura' => $request->abreviatura,
                'code' => $request->code,
                'color' => $request->color,
                'ingreso' => $request->ing
            ]);

            return response()->json(data: ['success' => 'Se creo la Asistencia']);
        } catch (\Throwable $th) {
            return response()->json(data: ['error' => 'Hubo un erro  ' . $th->getMessage()]);
        }
    }

    public function deleteAsistencia(Request $request, $id)
    {
        $data = [];
        try {
            $id_asistencia = TipoAsistencia::findOrFail($id);
            $id_asistencia->delete();

            return response()->json(data: ['success' => 'Elimino el Registro']);
        } catch (\Throwable $th) {
            return response()->json(data: ['error' => 'Hubo un erro ' . $th->getMessage()]);
        }
    }

    public function editAsistencia(Request $request, $id)
    {

        try {
            $asistencia = TipoAsistencia::findOrFail($id);
            return response()->json($asistencia);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Hubo un erro ' . $th->getMessage()]);
        }
    }

    public function updateAsistencia(Request $request, $id)
    {

        try {
            $asistencia = TipoAsistencia::findOrFail(id: $id);
            $asistencia->update([
                'nombre' => $request->nombre,
                'abreviatura' => $request->abreviatura,
                'code' => $request->code,
                'color' => $request->color,
                'ingreso' => $request->ing
            ]);
            return response()->json(['success' => 'Se actualizo con Exito']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Hubo un erro ' . $th->getMessage()]);
        }
    }
}
