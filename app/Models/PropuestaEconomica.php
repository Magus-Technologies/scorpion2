<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropuestaEconomica extends Model
{
    use HasFactory;

    protected $table = 'propuesta_economica';

    protected $fillable = [
        'id_cotizacion',
        'tipo_doc',
        'condicion_pago',
        'fecha_emision',
        'moneda',
        'tipo_cambio',
        'igv',
        'servicio_cotizar',
        'propuesta_pdf',
        'detalle_servicio',
        'costo_unitario',
        'costo_total',
        'estado',
    ];

    // Relación con Cotizacion
    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'id_cotizacion');
    }
}
