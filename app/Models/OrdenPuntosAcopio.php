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
}
