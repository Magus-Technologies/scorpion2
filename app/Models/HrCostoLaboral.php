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
        'asignacion_familiar',
        'banco_sueldo',
        'cta_sueldo',
        'banco_cts',
        'cuenta_cts',
        'total_sueldos',
        'total_movilidad',
        'total_sueldo_movilidad',
        'seguro_vida_ley',
        'tiempo_contratado',
        'inicio_contrato',
        'fin_contrato',
        'afp_onp',
        'cuspp',
        'afp_comision',
        'edad',
        'meses_trabajo',
        'vacaciones',
        'observacion',
        'seguro_afp_pj',
        'onp_pj'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
