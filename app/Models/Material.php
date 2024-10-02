<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $table = 'material';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Relación con DetalleResiduo
    public function detallesResiduos()
    {
        return $this->hasMany(DetalleResiduo::class, 'id_material', 'id');
    }
}

