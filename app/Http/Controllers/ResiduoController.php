<?php

namespace App\Http\Controllers;

use App\Models\CodigoBasilea;
use App\Models\EstadoResiduo;
use App\Models\Medida;
use App\Models\PeligrosidadResiduo;
use App\Models\Residuo;
use App\Models\TipoResiduo;
use App\Models\ValoracionResiduo;
use App\Models\CondicionUso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResiduoController extends Controller
{
    public function index()
    {
        $residuos = Residuo::with('tipoResiduo')->with('unidad')->get();
        $medidas = Medida::all();
        $tipoResiduo = TipoResiduo::all();
        $peligrosidades = PeligrosidadResiduo::all();
        $valoraciones = ValoracionResiduo::all();
        $estados = EstadoResiduo::all();
        $codigosBasilea = CodigoBasilea::all();
        $condicionUsos = CondicionUso::all();
        return view('modules.recoleccion-residuos.residuos', compact('residuos', 'medidas', 'tipoResiduo', 'peligrosidades', 'valoraciones', 'estados', 'codigosBasilea', 'condicionUsos'));
    }

    public function store(Request $request)
    {
        $residuo = Residuo::create($request->except(['msds']));
        if ($request->hasFile('msds')) {
            $file = $request->file('msds');
            $path = $file->store('msds', 'public');
            $residuo->msds = $path;
        }

        $residuo->save();
        return response()->json($residuo);
    }

    public function show($id)
    {
        $residuo = Residuo::findOrFail($id);
        return response()->json($residuo);
    }

    public function update(Request $request, $id)
    {
        $residuo = Residuo::findOrFail($id);
        $residuo->update($request->except(['msds']));
        if ($request->hasFile('msds')) {
            $file = $request->file('msds');
            $path = $file->store('msds', 'public');
            $residuo->msds = $path;
        }
        $residuo->save();
        return response()->json($residuo);
    }

    public function destroy($id)
    {
        $residuo = Residuo::findOrFail($id);
        $residuo->delete();
        return response()->json(['message' => 'Residuo eliminado con éxito']);
    }

    public function verPdf($id)
    {
        $residuo = Residuo::findOrFail($id);

        if ($residuo->msds && Storage::disk('public')->exists($residuo->msds)) {
            $pdfUrl = "https://magus-qa.com/scorpion/public/storage/" . $residuo->msds;
            return redirect($pdfUrl);
        }

        return abort(404, 'PDF no encontrado');
    }
}
