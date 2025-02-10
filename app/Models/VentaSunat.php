<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentaSunat extends Model
{
    use HasFactory;

    protected $table = "ventas_sunat";

    protected $fillable = [
        'id_venta',
        'hash',
        'nombre_xml',
        'qr_data',
        'content_xml',
    ];
}
