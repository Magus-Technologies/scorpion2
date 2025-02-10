<?php

namespace App\Jobs;

use App\Models\Venta;
use App\Models\VentaSunat;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EnviarDocumentoSunatJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $venta;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Venta $venta)
    {
        $this->venta = $venta;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $ventaSunat = VentaSunat::where('id_venta', $this->venta->id_venta)->first();
        $nombreDocumento = $ventaSunat->nombre_xml;
        $xml = $ventaSunat->content_xml;
        $json = formatJsonFacturaBoleta($nombreDocumento, $xml);
        $response = app('App\Services\SunatService')->sendDocumentoBoletaFactura($json);
        $data = json_decode($response);

        // Crear carpeta si no existe
        $rutaCarpeta = public_path('cdrs');
        if (!file_exists($rutaCarpeta)) {
            mkdir($rutaCarpeta, 0777, true);
        }

        // Guardar el CDR
        $rutaArchivo = $rutaCarpeta . '/' . $data->nombre;
        file_put_contents($rutaArchivo, utf8_decode($data->cdr));

        // Actualizar estado
        $this->venta->update(['enviado_sunat' => 1]);
    }
}
