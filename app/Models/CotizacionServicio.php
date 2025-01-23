<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CotizacionServicio extends Model
{
    use HasFactory;
    protected $table = 'cotizacion_servicio';

    protected $fillable = [
        'id_cotizacion',
        'id_servicio',
        'nombre',
        'descripcion',
        'costo',
    ];

    // Relación con PropuestaEconomica
    public function propuestasEconomicas()
    {
        return $this->hasMany(PropuestaEconomica::class, 'id_cotizacion');
    }

    // Relación con servicio
    public function cotizacion()
    {
        return $this->hasMany(Cotizacion::class, 'id_cotizacion');
    }
}
