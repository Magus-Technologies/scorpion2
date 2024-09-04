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
        'nombre',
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
    ];

    // Define the relationship with DetalleResiduo through PuntoAcopioResiduo
    public function detallesResiduos()
    {
        return $this->belongsToMany(DetalleResiduo::class, 'punto_acopio_residuo', 'id_punto_acopio', 'id_detalle_residuo');
    }
}

