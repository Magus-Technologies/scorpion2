<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenPersonal extends Model
{
    use HasFactory;

    protected $table = 'orden_personal';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_orden',
        'id_personal',
    ];
}
