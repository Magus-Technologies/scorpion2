<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenPeligro extends Model
{
    use HasFactory;

    protected $table = 'orden_peligro';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_orden',
        'id_peligro',
    ];

    // Relación inversa con OrdenTrabajo (Un peligro pertenece a una orden)
    public function orden()
    {
        return $this->belongsTo(OrdenTrabajo::class, 'id_orden');
    }

    // Relación con Peligro (Obtiene los detalles completos del peligro)
    public function peligro()
    {
        return $this->belongsTo(Peligro::class, 'id_peligro');
    }
    
    public function riesgos()
    {
        return $this->hasManyThrough(PeligroRiesgo::class, Peligro::class, 'id', 'id_peligro', 'id_peligro', 'id');
    }
}
