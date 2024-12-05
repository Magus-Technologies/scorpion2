<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tareo extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'tareo';
    protected $fillable = ['id_empleado', 'compensacion_vacacional', 'otros', 'minutos_25', 'he_25','he_35', 'estado', 'fecha_inicio_vacaciones', 'fecha_fin_vacaciones', 'mes', 'year'];
}
