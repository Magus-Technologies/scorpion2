<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecoleccionResiduo extends Model
{
    use HasFactory;

    protected $table = 'recoleccion_residuo';

    protected $fillable = [
        'id_recoleccion',
        'tipo',
        'unidad_medida',
        'cantidad',
    ];
}
