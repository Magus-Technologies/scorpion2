<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubProcesos extends Model
{
    use HasFactory;

    protected $table = 'subprocesos';

    protected $fillable = [
        'id_proceso',
        'nombre'
    ];
}
