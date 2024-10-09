<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpresaGlobal extends Model
{
    use HasFactory;
    protected $table = 'empresas';
    protected $fillable = [
        'id_organizacion',
        'razon_social',
        'ruc',
        'telefono',
        'direccion',
        'correo',
        'condicion',
        'dni',
        'nombre'
    ];

    public function plantas()
    {
        return $this->hasMany(Planta::class, 'id_empresa');
    }

    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class, 'id_organizacion');
    }
}
