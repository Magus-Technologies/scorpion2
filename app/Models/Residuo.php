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
        'por_peligrosidad',
        'por_valorizacion',
        'estado',
        'codigo_basilea',
        'sub_cod_basilea',
        'um',
        'descripcion',
        'factor',
        'costo_comercializacion',
        'costo_disposición',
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
