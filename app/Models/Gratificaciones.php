<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gratificaciones extends Model
{
    use HasFactory;
    protected $table = 'gratificaciones';
    protected $fillable = [
        'id_empleado','grati_patrias_navidad','grati_proporcional','mes','year'
    ];
}
