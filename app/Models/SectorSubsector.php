<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectorSubsector extends Model
{
    use HasFactory;

    protected $table = 'sectores_subsectores';

    protected $fillable = [
        'nombre',
        'autoridad_sectorial',
        'descripcion',
    ];
}