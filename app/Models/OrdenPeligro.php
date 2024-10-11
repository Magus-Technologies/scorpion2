<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenPeligro extends Model
{
    use HasFactory;

    protected $table = 'orden_peligro';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_orden',
        'id_peligro',
    ];
}
