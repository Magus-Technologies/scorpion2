<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenPuntosAcopio extends Model
{
    use HasFactory;

    protected $table = 'orden_punto_acopio';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_orden',
        'id_punto_acopio',
    ];

    // Relación inversa con OrdenTrabajo (Un punto de acopio pertenece a una orden)
    public function orden()
    {
        return $this->belongsTo(OrdenTrabajo::class, 'id_orden');
    }

    // Relación con PuntoAcopio (Obtiene los detalles completos del punto de acopio)
    public function puntoAcopio()
    {
        return $this->belongsTo(PuntoAcopio::class, 'id_punto_acopio', 'codigo');
    }
}
