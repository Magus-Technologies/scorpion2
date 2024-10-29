<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modulos extends Model
{
    use HasFactory;
    protected $table = 'modulos';

    protected $fillable = [
        'nombre',
        'ruta',
        'icon',
        'img',
        'fondo',
        'tipo',
        'sub_tipo',
        'estado',
    ];

    // Relación muchos a muchos con Usuario
    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'modulos_usuario', 'id_modulo', 'id_usuario');
    }
}
