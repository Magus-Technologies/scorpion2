<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ausentismo extends Model
{
    use HasFactory;

    protected $table = 'ausentismos';

    protected $fillable = [
        'colaborador',
        'cargo',
        'sede',
        'tipo',
        'fecha_inicio',
        'numero_dias',
        'fecha_termino',
        'detalle',
        'estado',
    ];
}
