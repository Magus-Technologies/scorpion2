<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoAsistencia extends Model
{
    use HasFactory;
    protected $table = 'tipo_asistencia';
    protected $fillable = [
        'nombre',
        'abreviatura',
        'color',
        'code',
        'ingreso',
        'es_ausentismo'
    ];
    public $timestamps = false;
}
