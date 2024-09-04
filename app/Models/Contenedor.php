<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contenedor extends Model
{
    use HasFactory;

    protected $table = 'contenedor';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
    ];

    // Relación con DetalleResiduo
    public function detallesResiduos()
    {
        return $this->hasMany(DetalleResiduo::class, 'id_contendor', 'id');
    }
}

