<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';
    protected $fillable = ['empleado_id', 'fecha', 'tipo_asistencia', 'horas'];

    public function tipoDeAsistencia()
    {
        return $this->belongsTo(TipoAsistencia::class, 'tipo_asistencia', 'abreviatura');
    }
}
