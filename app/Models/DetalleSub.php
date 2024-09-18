<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleSub extends Model
{
    use HasFactory;

    protected $table = 'detalle_sub';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'sub_codigo'
    ];

    public function codigosBasilea()
    {
        return $this->belongsToMany(CodigoBasilea::class, 'codigo_basilea_sub', 'id_codigo_basilea', 'id_detalle_sub');
    }
}
