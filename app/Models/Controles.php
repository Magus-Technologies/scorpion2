<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Controles extends Model
{
    use HasFactory;

    protected $table = 'controles';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'jerarquia',
        'descripcion'
    ];
    
    // Relación con PeligroRiesgo
    public function peligrosRiesgosEliminacion()
    {
        return $this->hasMany(PeligroRiesgo::class, 'id_control_eliminacion');
    }

    public function peligrosRiesgosSustitucion()
    {
        return $this->hasMany(PeligroRiesgo::class, 'id_control_sustitucion');
    }

    public function peligrosRiesgosIngenieria()
    {
        return $this->hasMany(PeligroRiesgo::class, 'id_control_ingenieria');
    }

    public function peligrosRiesgosAdministrativo()
    {
        return $this->hasMany(PeligroRiesgo::class, 'id_control_administrativo');
    }

    public function peligrosRiesgosEpp()
    {
        return $this->hasMany(PeligroRiesgo::class, 'id_control_epp');
    }
}
