<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenTrabajo extends Model
{
    use HasFactory;

    protected $table = 'orden_trabajo';
    protected $primaryKey = 'id';
    protected $fillable = [
        'fecha_ejecucion',
        'codigo',
        'hora_inicio',
        'supervisor_responsable',
        'vehiculo_asignado',
        'lider_activdad',
        'id_cotizacion',
    ];
}
