<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;

class ApiReniecController extends Controller
{
    public function getDni(Request $request)
    {

        if (!$request->dni) {
            return response()->json(['error' => 'Error al obtener la información.'], 500);
        }

        $token = env('API_TOKEN');
        $url = "https://dniruc.apisperu.com/api/v1/dni/{$request->dni}?token={$token}";

        try {
            $response = file_get_contents($url);
            if ($response === false) {
                return response()->json(['error' => 'Error al obtener la información.'], 500);
            }
            return response()->json(json_decode($response, true));
        } catch (Exception $e) {
            return response()->json(['error' => 'Excepción capturada: ' . $e->getMessage()], 500);
        }
    }
}
