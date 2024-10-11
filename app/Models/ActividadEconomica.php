<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadEconomica extends Model
{
    use HasFactory;

    protected $table = 'actividad_economica';
    public $timestamps = false;
    protected $fillable = ['nombre', 'descripcion'];
}
