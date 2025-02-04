<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoEmpresa extends Model
{
    use HasFactory;

    protected $table = 'documentos_empresas';
    protected $primaryKey = 'id_tido';
    public $timestamps = false;
    protected $fillable = [
        'id_tido',
        'sucursal',
        'serie',
        'numero',
    ];
}
