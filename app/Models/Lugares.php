<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lugares extends Model
{
    use HasFactory;

    protected $table = 'lugares';

    protected $fillable = [
        'planta',
        'area',
        'codigo',
        'lugar',
        'vista',
        'lat',
        'lon',
        'clasificacion',
        'techo',
        'puerta',
        'rejas_cerco',
        'seguros',
        'rampa_base',
        'bandejas',
        'panel_cartillas',
        'senalitica',
        'iluminacion',
        'ventilacion',
        'obs',
        'capacidad',
        'responsable',
        'asignado',
        'frecuencia',
        'lun',
        'mar',
        'mie',
        'jue',
        'vie',
        'sab',
        'dom',
        'detalles'
    ];
}
