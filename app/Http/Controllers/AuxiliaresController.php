<?php

namespace App\Http\Controllers;

use App\Models\TipoResiduo;
use Illuminate\Http\Request;

class AuxiliaresController extends Controller
{
    public function index()
    {
        return view('modules.recoleccion-residuos.auxiliares');
    }

    public function getAll(Request $request)
    {
        $model =  $this->checkModel($request->filtro);
        $data = $model::all();
        return response()->json($data);
    }

    public function getOne(Request $request)
    {
        $model =  $this->checkModel($request->filtro);
        $data = $model::find($request->id);
        return response()->json($data);
    }

    public function update(Request $request) 
    {
        $model =  $this->checkModel($request->model);
        $residuo = $model::findOrFail($request->idModel);
        $residuo->update($request->all());
        return response()->json($residuo);
    }

    public function destroy(Request $request)
    {
        $model =  $this->checkModel($request->filtro);
        $residuo = $model::findOrFail($request->id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function store(Request $request)
    {
        $model =  $this->checkModel($request->filtro);
        $result = $model::create($request->all());
        return response()->json($result);
    }
    
    private function checkModel($nameModel)
    {
        // Determinar el nombre del modelo, incluyendo el espacio de nombres
        $model = $nameModel ? 'App\\Models\\' . $nameModel : 'App\\Models\\TipoResiduo';

        // Verificar si la clase del modelo existe
        if (!class_exists($model)) {
            return response()->json(['error' => 'El modelo especificado no existe.'], 404);
        }
        return $model;
    }
}
