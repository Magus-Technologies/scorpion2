<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GenerateQr extends Controller
{
    public function generateQr($id)
    {
        // Generar el QR
        $qrCode = QrCode::format('png')->size(200)->generate($id);

        return response($qrCode)->header('Content-type', 'image/png');
    }

    public function generarQrEmpleado($id)
    {
        $url = route('empleado.fotocheck', ['id' => $id]); // Ruta que mostrará el fotocheck
        $qrCode = QrCode::format('png')->size(200)->generate($url);

        return response($qrCode)->header('Content-type', 'image/png');
    }
}
