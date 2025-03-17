<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenPersonal extends Model
{
    use HasFactory;

    protected $table = 'orden_personal';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_orden',
        'id_personal',
        'firmado',
    ];

    // Relación inversa con OrdenTrabajo (Un personal pertenece a una orden)
    public function orden()
    {
        return $this->belongsTo(OrdenTrabajo::class, 'id_orden');
    }

    // Relación con Usuario (Obtiene los detalles completos del usuario)
    public function personal()
    {
        return $this->belongsTo(Empleado::class, 'id_personal');
    }
}
