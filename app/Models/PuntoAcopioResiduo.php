<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PuntoAcopioResiduo extends Model
{
    use HasFactory;

    protected $table = 'punto_acopio_residuo';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_punto_acopio',
        'id_detalle_residuo',
    ];

    // Define the relationship with PuntoAcopio
    public function puntoAcopio()
    {
        return $this->belongsTo(PuntoAcopio::class, 'id_punto_acopio', 'id');
    }

    // Define the relationship with DetalleResiduo
    public function detalleResiduo()
    {
        return $this->belongsTo(DetalleResiduo::class, 'id_detalle_residuo', 'id');
    }
}
