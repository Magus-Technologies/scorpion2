<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoResiduo extends Model
{
    use HasFactory;

    protected $table = 'tipo_residuo';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'color',
        'es_reaprovechable',
        'es_peligroso',
        'estado',
        'descripcion'
    ];

    // Relación con DetalleResiduo
    public function detallesResiduos()
    {
        return $this->hasMany(DetalleResiduo::class, 'id_tipo_residuo', 'id');
    }

    // Relación con Residuo
    public function residuos()
    {
        return $this->hasMany(Residuo::class, 'tipo', 'id');
    }
}
