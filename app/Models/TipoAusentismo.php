<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoAusentismo extends Model
{
    use HasFactory;
    protected $table = 'tipo_ausentismo';
    protected $fillable = [
        'nombre',
    ];
    public $timestamps = false;
}
