<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    public $timestamps = false;
    protected $table = 'usuario';
    protected $primaryKey = 'id';
    protected $fillable = [
        'usuario',
        'clave',
        'nombre',
        'estado',
        'id_rol',
        'correo',
        'celular',
        'planta'
    ];

    // Relación con Rol
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    // Relación con Sede
    public function planta()
    {
        return $this->belongsTo(Planta::class, 'planta');
    }

    // Relación muchos a muchos con Modulos
    public function modulos()
    {
        return $this->belongsToMany(Modulos::class, 'modulos_usuario', 'id_usuario', 'id_modulo');
    }

    // En tu modelo User
    public function plantaRelacion()
    {
        return $this->belongsTo(Planta::class, 'planta');
    }
}
