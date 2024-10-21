<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeligroRiesgo extends Model
{
    use HasFactory;

    protected $table = 'peligro_riesgo_control';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id_peligro',
        'id_riesgo',
        'id_control_eliminacion',
        'id_control_sustitucion',
        'id_control_ingenieria',
        'id_control_administrativo',
        'id_control_epp',
    ];

    // Relación con el modelo Peligro
    public function peligro()
    {
        return $this->belongsTo(Peligro::class, 'id_peligro');
    }

    // Relación con el modelo Peligro
    public function riesgo()
    {
        return $this->belongsTo(Riesgo::class, 'id_riesgo');
    }

    // Relación con los controles
    public function controlEliminacion()
    {
        return $this->belongsTo(Controles::class, 'id_control_eliminacion');
    }

    public function controlSustitucion()
    {
        return $this->belongsTo(Controles::class, 'id_control_sustitucion');
    }

    public function controlIngenieria()
    {
        return $this->belongsTo(Controles::class, 'id_control_ingenieria');
    }

    public function controlAdministrativo()
    {
        return $this->belongsTo(Controles::class, 'id_control_administrativo');
    }

    public function controlEpp()
    {
        return $this->belongsTo(Controles::class, 'id_control_epp');
    }
}
