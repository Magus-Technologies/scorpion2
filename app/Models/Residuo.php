<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Residuo extends Model
{
    use HasFactory;

    protected $table = 'residuos';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'tipo',
        'caracteristica',
        'condicion',
        'peligrosidad',
        'estado',
        'um',
        'factor',
        'costo_comercializacion',
        'costo_disposicion',
        'codigo_basilea',
        'sub_cod_basilea',
        'descripcion',
        'msds'
    ];

    public function tipoResiduo()
    {
        return $this->belongsTo(TipoResiduo::class, 'tipo', 'id');
    }

    public function unidad()
    {
        return $this->belongsTo(Medida::class, 'um', 'id');
    }
}
