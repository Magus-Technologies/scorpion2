<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\HrEmpleado;

class HrCostoLaboral extends Model
{
    use HasFactory;

    protected $table = 'hr_costo_laboral';

    protected $fillable = [
        'empleado_id',
        'sueldo_basico',
        'asignacion_familiar_monto',
        'banco_sueldo',
        'cta_sueldo',
        'banco_cts',
        'cuenta_cts',
        'total_sueldos',
        'total_movilidad',
        'inicio_contrato',
        'fin_contrato',
        'tiempo_contrato',
        'afp_comision',
        'meses_trabajo',
        'seguro_afp',
        'onp_porcentaje',
        'observacion'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
