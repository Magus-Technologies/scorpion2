<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_venta';

    protected $table = 'ventas';

    protected $fillable = [
        'id_tido',
        'id_tipo_pago',
        'fecha_emision',
        'fecha_vencimiento',
        'dias_pagos',
        'direccion',
        'serie',
        'numero',
        'id_cliente',
        'total',
        'estado',
        'enviado_sunat',
        'id_empresa',
        'sucursal',
        'apli_igv',
        'observacion',
        'igv',
        'medoto_pago_id',
        'pagado',
        'moneda',
        'cm_tc',
        'id_coti',
    ];
}
