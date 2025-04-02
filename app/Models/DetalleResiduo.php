<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleResiduo extends Model
{
    use HasFactory;

    protected $table = 'detalle_residuo';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_tipo_residuo',
        'id_contendor',
        'id_material',
        'cantidad',
        'capacidad',
        'id_medida',
        'tapa',
        'contenedores',
        'rotulacion',
        'pintura',
    ];

    // Relación con PuntoAcopio
    public function puntosAcopio()
    {
        return $this->belongsToMany(PuntoAcopio::class, 'punto_acopio_residuo', 'id_detalle_residuo', 'id_punto_acopio');
    }

    // Relación con Contenedor
    public function contenedor()
    {
        return $this->belongsTo(Contenedor::class, 'id_contendor', 'id');
    }

    // Relación con Material
    public function material()
    {
        return $this->belongsTo(Material::class, 'id_material', 'id');
    }

    // Relación con Medida
    public function medida()
    {
        return $this->belongsTo(Medida::class, 'id_medida', 'id');
    }

    // Relación con TipoResiduo
    public function tipoResiduo()
    {
        return $this->belongsTo(TipoResiduo::class, 'id_tipo_residuo', 'id');
    }
}
