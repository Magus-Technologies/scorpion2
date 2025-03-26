<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PuntoAcopio extends Model
{
    use HasFactory;

    protected $table = 'puntos_acopio';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'codigo',
        'descripcion',
        'area',
        'techo',
        'puerta',
        'rejas_cerco',
        'seguros',
        'rampa_base',
        'bandejas',
        'panel_cartillas',
        'senalitica',
        'lat',
        'lon',
        'frecuencia',
        'image',
        'lun',
        'mar',
        'mie',
        'jue',
        'vie',
        'sab',
        'dom',
        'detalles'
    ];

    // Define the relationship with DetalleResiduo through PuntoAcopioResiduo
    public function detallesResiduos()
    {
        return $this->belongsToMany(DetalleResiduo::class, 'punto_acopio_residuo', 'id_punto_acopio', 'id_detalle_residuo');
    }
}

