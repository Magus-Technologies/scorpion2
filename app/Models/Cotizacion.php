<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones';

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected $fillable = [
        'cotizacion_numero',
        'gestor_comercial',
        'empresa_compania',
        'planta_instalacion',
        'contacto',
        'correo',
        'telefono',
        'asignar_tarea_a',
        'estado',
    ];

    // Relación con PropuestaEconomica
    public function propuestasEconomicas()
    {
        return $this->hasMany(PropuestaEconomica::class, 'id_cotizacion');
    }

    // Relación con servicio
    public function servicio()
    {
        return $this->hasMany(Servicio::class, 'id_cotizacion');
    }

    public function servicios()
    {
        return $this->hasMany(CotizacionServicio::class, 'id_cotizacion');
    }
}
