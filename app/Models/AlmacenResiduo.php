<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlmacenResiduo extends Model
{
    use HasFactory;

    protected $table = 'almacen_residuos';

    protected $fillable = [
        'almacenamiento_id',
        'residuo_id',
        'cantidad',
        'unidad',
        'calidad',
        'acondicionamiento',
        'almacen_destino',
        'peso'
    ];

    public function almacenamiento()
    {
        return $this->belongsTo(Almacen::class, 'almacenamiento_id');
    }
}
