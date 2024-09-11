<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodigoBasilea extends Model
{
    use HasFactory;

    protected $table = 'codigo_basilea';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function detallesSub()
    {
        return $this->belongsToMany(DetalleSub::class, 'codigo_basilea_sub', 'id_codigo_basilea', 'id_detalle_sub');
    }
}
