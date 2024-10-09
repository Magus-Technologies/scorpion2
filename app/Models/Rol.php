<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;

    protected $table = 'rol';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

     // Relación con Usuario (Un Rol puede tener muchos Usuarios)
     public function usuarios()
     {
         return $this->hasMany(Usuario::class, 'rol_id');
     }
}
