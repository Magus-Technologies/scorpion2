<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TallaRopa extends Model
{
    use HasFactory;

    protected $table = 'tallas_ropa';
    protected $primaryKey = 'id';
    protected $fillable = [
        'talla',
    ];
}
