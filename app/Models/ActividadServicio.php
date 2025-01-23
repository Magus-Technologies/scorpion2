<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadServicio extends Model
{
    use HasFactory;

    protected $table = 'actividad_servicio';

    protected $fillable = [
        'proceso',
        'subproceso',
        'actividad',
        'tipo',
        'frecuencia',
    ];

    public function proceso()
    {
        return $this->belongsTo(Proceso::class, 'proceso', 'nombre');
    }
}
