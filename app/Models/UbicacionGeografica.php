<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UbicacionGeografica extends Model
{
    use HasFactory;

    protected $table = 'ubicacion_geografica';
    protected $primaryKey = 'id';
    protected $fillable = [
        'codigo',
        'distrito',
    ];
}
