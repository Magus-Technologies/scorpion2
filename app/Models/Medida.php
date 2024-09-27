<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medida extends Model
{
    use HasFactory;

    protected $table = 'medida';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'abreviatura'
    ];

    // Relación con DetalleResiduo
    public function detallesResiduos()
    {
        return $this->hasMany(DetalleResiduo::class, 'id_medida', 'id');
    }

    public function residuos()
    {
        return $this->hasMany(Residuo::class, 'um', 'id');
    }
}
