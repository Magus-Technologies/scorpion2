<?php

namespace App\Http\Controllers;

use App\Services\Sunat;
use Illuminate\Http\Request;

class SunatController extends Controller
{
    protected $sunatService;

    public function __construct(Sunat $sunatService)
    {
        $this->sunatService = $sunatService;
    }

    /**
     * Guarda el certificado .pem para un RUC dado.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $ruc
     * @return \Illuminate\Http\JsonResponse
     */


}
