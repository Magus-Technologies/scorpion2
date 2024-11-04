<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planta extends Model
{
    use HasFactory;

    protected $table = 'planta';

    protected $fillable = [
        'id_empresa',
        'denominacion_planta',
        'tipo_planta',
        'direccion_planta',
        'distrito_planta',
        'provincia_planta',
        'departamento_planta',
        'ubigeo_planta',
        'norte_planta',
        'sur_planta',
        'zona_planta',
        'actividad_planta',
        'sector_planta',
        'dni_planta',
        'nombres_planta',
        'cargo_planta',
        'correo_planta',
        'telefono_planta',
        'iga_planta',
        'institucion_planta',
        'fecha_aprobacion_planta',
        'resolucion_planta',
        'lon',
        'lat',
    ];

    public function areas()
    {
        return $this->hasMany(AreaEmpresa::class, 'id_planta');
    }

    public function empresa()
    {
        return $this->belongsTo(EmpresaGlobal::class, 'id_empresa');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_planta', 'dep_cod');
    }

    public function provincia()
    {
        return $this->belongsTo(Provincia::class, 'provincia_planta', 'pro_id');
    }

    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'distrito_planta', 'dis_id');
    }

    // Relación con Usuario (Una Sede puede tener muchos Usuarios)
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'planta');
    }
}
