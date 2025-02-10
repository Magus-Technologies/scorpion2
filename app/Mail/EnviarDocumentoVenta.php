<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnviarDocumentoVenta extends Mailable
{
    use Queueable, SerializesModels;

    public $mensaje;
    public $pdfPath;

    public function __construct($mensaje, $pdfPath)
    {
        $this->mensaje = $mensaje;
        $this->pdfPath = $pdfPath;
    }

    public function build()
    {
        return $this->subject('Documento de Venta')
            ->view('emails.documento_venta')
            ->attach($this->pdfPath, [
                'as' => 'Documento_Venta.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}
