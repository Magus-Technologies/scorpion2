<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'dni',
        'nombre_completo',
        'status',
        'operacion',
        'fecha_nacimiento',
        'edad',
        'sexo',
        'grupo_sanguineo',
        'estado_civil',
        'numero_dependientes',
        'documento_estado_civil',
        'cargo',
        'jornada',
        'asignacion_familiar',
        'tipo_contrato',
        'fecha_ingreso',
        'fecha_fin_contrato',
        'anios_servicio',
        'pensiones',
        'personal_confianza',
        'sanciones',
        'motivo_cese',
        'observaciones_cese',
        'grado_instruccion',
        'institucion',
        'colegiatura_registro',
        'profesion',
        'situacion_salud_dx',
        'enfermedades_trabajador',
        'atencion_salud',
        'centro_salud_adscrito',
        'condicion_vivienda',
        'material_vivienda',
        'habitaciones_vivienda',
        'dormitorios',
        'ambientes',
        'servicios',
        'overol',
        'polo_casaca',
        'zapato',
        'lugar_nacimiento',
        'direccion_actual',
        'departamento',
        'provincia',
        'distrito',
        'referencia',
        'ubicacion_google_maps',
        'correo',
        'contacto_emergencia',
        'contacto_parentesco',
        'parentesco',
        'empresa',
        'sede',
        'empleador',
        'celular',
        'anios_experencia',
        'anios_cargo',
        'categoria',
        'cuspp',
        'horario',
        'firma',
        'organizacion',
    ];

    // Atributo calculado para 'anios_servicio'
    public function getAniosServicioAttribute()
    {
        if (!$this->fecha_ingreso) {
            return null;
        }

        $fechaIngreso = Carbon::parse($this->fecha_ingreso);
        $aniosServicio = $fechaIngreso->diffInYears(Carbon::now());

        return $aniosServicio;
    }

    public function costos()
    {
        return $this->hasOne(HrCostoLaboral::class, 'empleado_id');
    }

    public function laborales()
    {
        return $this->hasOne(HrEmpleadoLaboral::class, 'empleado_id');
    }
}
