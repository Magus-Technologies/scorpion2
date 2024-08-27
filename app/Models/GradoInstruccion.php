<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradoInstruccion extends Model
{
    use HasFactory;
    protected $table = 'nivel_formacion';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nivel',
    ];
}
