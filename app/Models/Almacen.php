<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Almacen extends Model
{
    use HasFactory;

    protected $table = 'almacenamientos';

    protected $fillable = [
        'fecha',
        'hora',
        'origen',
        'generador',
        'datos_generador',
        'area',
        'lugar_especifico',
        'vehiculo',
        'placa',
        'entregado_por',
        'recepcionado_por',
        'observaciones',
        'evidencia',
        'id_planta'
    ];

    public function residuos()
    {
        return $this->hasMany(AlmacenResiduo::class, 'almacenamiento_id');
    }
}
