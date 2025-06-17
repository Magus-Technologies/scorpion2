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
        'orden_numero',
        'hora_inicio',
        'supervisor_responsable',
        'vehiculo_asignado',
        'lider_activdad',
        'id_cotizacion',
        'id_servicio',
        'estado',
        'turno',
        'accion_preventiva',
        'recomendaciones_supervisor',
        'firmado',
        'empresa',
        'planta',
        'servicio',
        'tipo_servicio'
    ];

    // Relación con OrdenPeligro (Una orden puede tener muchos peligros)
    public function peligros()
    {
        return $this->hasMany(OrdenPeligro::class, 'id_orden');
    }

    // Relación con OrdenPersonal (Una orden puede tener muchos personales)
    public function personal()
    {
        return $this->hasMany(OrdenPersonal::class, 'id_orden');
    }

    // Relación con OrdenPuntosAcopio (Una orden puede tener muchos puntos de acopio)
    public function puntosAcopio()
    {
        return $this->hasMany(OrdenPuntosAcopio::class, 'id_orden');
    }

    // Relación con Usuario (supervisor_responsable)
    public function supervisor()
    {
        return $this->belongsTo(Empleado::class, 'supervisor_responsable', 'id');
    }

    // Relación con Cotizacion (Una orden pertenece a una cotización)
    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'id_cotizacion', 'id');
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_asignado', 'id');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio');
    }

    public function cotizacionServicio()
    {
        return $this->belongsTo(CotizacionServicio::class, 'id_servicio');
    }
}
