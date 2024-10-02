<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropuestaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->from('envios@magustechnologies.com', 'Propuesta Económica')
            ->view('emails.propuesta')
            ->subject('Propuesta Económica')
            ->with($this->data);
    }
}
