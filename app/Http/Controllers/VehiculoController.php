<?php

namespace App\Http\Controllers;

use App\Models\Carroceria;
use App\Models\Categoria;
use App\Models\Combustible;
use App\Models\Condicion;
use App\Models\MarcasCarro;
use App\Models\Planta;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    public function index()
    {
        $marcasCarro = MarcasCarro::all();
        $categorias = Categoria::all();
        $carrocerias = Carroceria::all();
        $condiciones = Condicion::all();
        $combustibles = Combustible::all();
        $plantas = Planta::all();
        return view('modules.estructura.vehiculos', compact('marcasCarro', 'categorias', 'carrocerias', 'condiciones', 'combustibles', 'plantas'));
    }

    public function store(Request $request)
    {
        // Manejar archivos y almacenar rutas
        $data = $request->except([
            'foto_placa',
            'inspeccion_tecnica_archivo',
            'soat_archivo',
            'seguro_vehicular_archivo',
            'gps_archivo',
            'tuc_archivo',
            'certificado_habilitacion_archivo',
            'resolucion_habilitacion_archivo',
            'poliza_responsabilidad_civil_archivo',
            'tarjeta_propiedad_archivo'
        ]);

        // Subida de archivos
        if ($request->hasFile('foto_placa')) {
            $data['foto_placa'] = $request->file('foto_placa')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('inspeccion_tecnica_archivo')) {
            $data['inspeccion_tecnica_archivo'] = $request->file('inspeccion_tecnica_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('soat_archivo')) {
            $data['soat_archivo'] = $request->file('soat_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('seguro_vehicular_archivo')) {
            $data['seguro_vehicular_archivo'] = $request->file('seguro_vehicular_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('gps_archivo')) {
            $data['gps_archivo'] = $request->file('gps_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('tuc_archivo')) {
            $data['tuc_archivo'] = $request->file('tuc_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('certificado_habilitacion_archivo')) {
            $data['certificado_habilitacion_archivo'] = $request->file('certificado_habilitacion_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('resolucion_habilitacion_archivo')) {
            $data['resolucion_habilitacion_archivo'] = $request->file('resolucion_habilitacion_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('poliza_responsabilidad_civil_archivo')) {
            $data['poliza_responsabilidad_civil_archivo'] = $request->file('poliza_responsabilidad_civil_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('tarjeta_propiedad_archivo')) {
            $data['tarjeta_propiedad_archivo'] = $request->file('tarjeta_propiedad_archivo')->store('vehiculos', 'custom_public');
        }
        // Crear el registro en la base de datos
        Vehiculo::create($data);

        return response()->json(['success' => 'Vehículo guardado exitosamente']);
    }

    public function showAll()
    {
        $vehiculos = Vehiculo::all();  // Devuelve todos los vehículos
        return response()->json($vehiculos);
    }

    public function documents($id)
    {
        $vehiculo = Vehiculo::find($id);

        // Lista de documentos y sus rutas, verificando si existen
        $documents = [
            'Foto Placa' => $vehiculo->foto_placa ? asset('storage/' . $vehiculo->foto_placa) : null,
            'Inspección Técnica' => $vehiculo->inspeccion_tecnica_archivo ? asset('storage/' . $vehiculo->inspeccion_tecnica_archivo) : null,
            'SOAT' => $vehiculo->soat_archivo ? asset('storage/' . $vehiculo->soat_archivo) : null,
            'Seguro Vehicular' => $vehiculo->seguro_vehicular_archivo ? asset('storage/' . $vehiculo->seguro_vehicular_archivo) : null,
            'GPS' => $vehiculo->gps_archivo ? asset('storage/' . $vehiculo->gps_archivo) : null,
            'TUC' => $vehiculo->tuc_archivo ? asset('storage/' . $vehiculo->tuc_archivo) : null,
            'Certificado Habilitación' => $vehiculo->certificado_habilitacion_archivo ? asset('storage/' . $vehiculo->certificado_habilitacion_archivo) : null,
            'Resolución Habilitación' => $vehiculo->resolucion_habilitacion_archivo ? asset('storage/' . $vehiculo->resolucion_habilitacion_archivo) : null,
            'Póliza Responsabilidad Civil' => $vehiculo->poliza_responsabilidad_civil_archivo ? asset('storage/' . $vehiculo->poliza_responsabilidad_civil_archivo) : null,
        ];

        return response()->json($documents);
    }


    public function delete($id)
    {
        $vehiculo = Vehiculo::find($id);
        $vehiculo->delete();

        return response()->json(['success' => 'Vehículo eliminado con éxito']);
    }

    public function update(Request $request)
    {
        // Obtener el id del registro que se va a actualizar
        $id = $request->input('id');

        // Buscar el registro por su id
        $vehiculo = Vehiculo::findOrFail($id);

        // Manejar archivos y almacenar rutas
        $data = $request->except([
            'foto_placa',
            'inspeccion_tecnica_archivo',
            'soat_archivo',
            'seguro_vehicular_archivo',
            'gps_archivo',
            'tuc_archivo',
            'certificado_habilitacion_archivo',
            'resolucion_habilitacion_archivo',
            'poliza_responsabilidad_civil_archivo'
        ]);

        // Subida de archivos
        if ($request->hasFile('foto_placa')) {
            $data['foto_placa'] = $request->file('foto_placa')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('inspeccion_tecnica_archivo')) {
            $data['inspeccion_tecnica_archivo'] = $request->file('inspeccion_tecnica_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('soat_archivo')) {
            $data['soat_archivo'] = $request->file('soat_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('seguro_vehicular_archivo')) {
            $data['seguro_vehicular_archivo'] = $request->file('seguro_vehicular_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('gps_archivo')) {
            $data['gps_archivo'] = $request->file('gps_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('tuc_archivo')) {
            $data['tuc_archivo'] = $request->file('tuc_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('certificado_habilitacion_archivo')) {
            $data['certificado_habilitacion_archivo'] = $request->file('certificado_habilitacion_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('resolucion_habilitacion_archivo')) {
            $data['resolucion_habilitacion_archivo'] = $request->file('resolucion_habilitacion_archivo')->store('vehiculos', 'custom_public');
        }
        if ($request->hasFile('poliza_responsabilidad_civil_archivo')) {
            $data['poliza_responsabilidad_civil_archivo'] = $request->file('poliza_responsabilidad_civil_archivo')->store('vehiculos', 'custom_public');
        }

        // Actualizar el registro en la base de datos
        $vehiculo->update($data);

        return response()->json(['success' => 'Vehículo actualizado exitosamente']);
    }

    public function getOne(Request $request)
    {
        $vehiculo = Vehiculo::find($request->id);
        return response()->json($vehiculo);
    }
}
