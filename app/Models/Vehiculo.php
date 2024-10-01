<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $table = 'vehiculos';

    protected $fillable = [
        'placa',
        'foto_placa',
        'marca',
        'categoria',
        'color',
        'ano',
        'carroceria',
        'ejes',
        'carga_util_m3',
        'carga_util_ton',
        'combustible',
        'condicion',
        'ubicacion',
        'inspeccion_tecnica_inicio',
        'inspeccion_tecnica_vencimiento',
        'inspeccion_tecnica_archivo',
        'soat_inicio',
        'soat_vencimiento',
        'soat_archivo',
        'seguro_vehicular_inicio',
        'seguro_vehicular_vencimiento',
        'seguro_vehicular_archivo',
        'gps_inicio',
        'gps_vencimiento',
        'gps_archivo',
        'tuc_inicio',
        'tuc_vencimiento',
        'tuc_archivo',
        'certificado_habilitacion_inicio',
        'certificado_habilitacion_vencimiento',
        'certificado_habilitacion_archivo',
        'resolucion_habilitacion_inicio',
        'resolucion_habilitacion_vencimiento',
        'resolucion_habilitacion_archivo',
        'poliza_responsabilidad_civil_inicio',
        'poliza_responsabilidad_civil_vencimiento',
        'poliza_responsabilidad_civil_archivo',
        'placa_remolque',
        'tarjeta_propiedad_inicio',
        'tarjeta_propiedad_vencimiento',
        'tarjeta_propiedad_archivo'
    ];
}
