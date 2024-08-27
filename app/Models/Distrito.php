<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distrito extends Model
{
    use HasFactory;
    protected $table = 'dir_distrito';
    protected $primaryKey = 'dis_id';
    protected $fillable = [
        'dis_nombre',
        'dis_codigo',
        'pro_cod',
        'dep_codigo',
    ];
}
