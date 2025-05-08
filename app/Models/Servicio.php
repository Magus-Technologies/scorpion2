<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicios';

    protected $fillable = [
        'id_cotizacion',
        'id_servicio_coti',
        'fecha_programada',
        'fecha_finaliza',
        'dias_servicio',
        'frecuencia',
        'responsable',
        'estado',
        'empresa',
        'planta',
    ];

    // Relación con Cotizacion
    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'id_cotizacion');
    }

    public function propuestasEconomicas()
    {
        return $this->hasManyThrough(PropuestaEconomica::class, Cotizacion::class, 'id', 'id_cotizacion', 'id_cotizacion', 'id');
    }

    public function servicio()
    {
        return $this->belongsTo(CotizacionServicio::class, 'id_servicio_coti');
    }

    public function ordenes()
    {
        return $this->hasMany(OrdenTrabajo::class, 'id_servicio', 'id');
    }
}
