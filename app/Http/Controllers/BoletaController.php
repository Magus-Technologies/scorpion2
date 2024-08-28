<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Importa la clase PDF

class BoletaController extends Controller
{
    public function generatePDF()
    {
        $logoPath = public_path('images/scorpion.png');
        $logoPath = base64_encode(file_get_contents($logoPath));

        $data = [
            'title' => 'Boleta de Pago',
            'date' => date('m/d/Y'),
            'logo' => 'data:image/png;base64,' . $logoPath
        ];
        $pdf = Pdf::loadView('template.boleta', $data);

        // El PDF se mostrará en una nueva pestaña del navegador
        return $pdf->stream('boleta-pago.pdf');
    }
}
