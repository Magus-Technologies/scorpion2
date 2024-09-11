<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodigoBasileaSub extends Model
{
    use HasFactory;

    protected $table = 'codigo_basilea_sub';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_codigo_basilea',
        'id_detalle_sub',
    ];

    // Define the relationship with PuntoAcopio
    public function codigoBasilea()
    {
        return $this->belongsTo(CodigoBasilea::class, 'id_codigo_basilea', 'id');
    }

    // Define the relationship with DetalleResiduo
    public function detalleSub()
    {
        return $this->belongsTo(DetalleSub::class, 'id_detalle_sub', 'id');
    }
}
