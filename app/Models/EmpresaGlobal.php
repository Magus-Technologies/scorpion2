<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpresaGlobal extends Model
{
    use HasFactory;
    protected $table = 'empresas';
    protected $fillable = [
        'codigo_grupo', 'razon_social_grupo', 'direccion_grupo',
        'codigo_empresa', 'ruc_empresa', 'razon_social_empresa',
        'direccion_empresa', 'correo_empresa', 'condicion_empresa',
        'dni_empresa', 'nombres_empresa', 'codigo_planta',
        'denominacion_planta', 'tipo_planta', 'direccion_planta',
        'distrito_planta', 'provincia_planta', 'departamento_planta',
        'ubigeo_planta', 'norte_planta', 'sur_planta', 'zona_planta',
        'actividad_planta', 'sector_planta', 'iga_planta',
        'intitucion_planta', 'fecha_aprobacion_planta',
        'resolucion_planta', 'codigo_area', 'denominacion_area',
        'tipo_area', 'dni_area', 'responsable_area', 'cargo_area',
        'correo_area', 'telefono_area'
    ];
}
