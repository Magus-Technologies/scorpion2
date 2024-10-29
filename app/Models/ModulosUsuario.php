<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModulosUsuario extends Model
{
    use HasFactory;

    protected $table = 'modulos_usuario';
    public $timestamps = false;

    protected $fillable = [
        'id_modulo',
        'id_usuario',
        'estado'
    ];

    // Relación inversa con Modulos
    public function modulo()
    {
        return $this->belongsTo(Modulos::class, 'id_modulo');
    }
}
