<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AreaEmpresa extends Model
{
    use HasFactory;

    protected $table = 'area_empresa';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_planta',
        'denominacion_area',
        'tipo_area',
        'numero_colaboradores',
        'dni_area',
        'responsable_area',
        'cargo_area',
        'correo_area',
        'telefono_area',
    ];

    public function planta()
    {
        return $this->belongsTo(Planta::class, 'id_planta');
    }
}
