<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lugares extends Model
{
    use HasFactory;

    protected $table = 'lugares';

    protected $fillable = [
        'planta',
        'area',
        'codigo',
        'lugar',
        'vista',
        'lat',
        'lon',
    ];
}
