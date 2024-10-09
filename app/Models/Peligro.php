<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peligro extends Model
{
    use HasFactory;

    protected $table = 'peligros';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'tipo',
        'descripcion'
    ];

     // Relación con PeligroRiesgo
     public function riesgos()
     {
         return $this->hasMany(PeligroRiesgo::class, 'id_peligro');
     }
}
