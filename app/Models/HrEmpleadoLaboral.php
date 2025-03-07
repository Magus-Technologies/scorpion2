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
        'de_grati',
        'cts_mensual',
        'grati_julio',
        'grati_diciembre',
        'vacaciones_mensual',
        'total_movilidad_costo_laboral',
        'total_sueldo_mov_bene'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
