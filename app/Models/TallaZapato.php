<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TallaZapato extends Model
{
    use HasFactory;

    protected $table = 'tallas_zapato';
    protected $primaryKey = 'id';
    protected $fillable = [
        'talla',
    ];
}
