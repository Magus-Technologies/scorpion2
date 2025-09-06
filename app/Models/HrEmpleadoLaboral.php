<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\HrEmpleado;

class HrEmpleadoLaboral extends Model
{
    use HasFactory;

    protected $table = 'hr_empleado_laboral';

    protected $fillable = [
        'empleado_id',
        'essalud_mensual',
        'sexto_gratificacion',
        'cts_mensual',
        'grati_julio',
        'grati_diciembre',
        'total_movilidad_costo',
        'total_sueldo_beneficios'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
