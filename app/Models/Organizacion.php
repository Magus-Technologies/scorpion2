<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organizacion extends Model
{
    use HasFactory;

    protected $table = 'organizacion';
    protected $primaryKey = 'id';
    protected $fillable = [
        'ruc',
        'razon_social',
        'direccion',
    ];

    public function empresas()
    {
        return $this->hasMany(EmpresaGlobal::class, 'id_organizacion');
    }
}
