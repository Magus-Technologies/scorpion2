<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class Sunat
{
    protected $client;
    protected $apiUrl;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiUrl = env('SUNAT_API_URL'); // Mejor usar config() en lugar de env()
    }

    public function sendRequest($endpoint, $method = 'POST', $data = [])
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'User-Agent: PostmanRuntime/7.42.0'
        ]);
        $result = curl_exec($ch);
        curl_close($ch);
        $result = mb_substr($result, 1);
        return $result;
    }

    public function getXmlSunat($data)
    {
        return $this->sendRequest('/generar/comprobante/electronico', 'POST', $data);
    }

    public function sendDocumentoBoletaFactura($data)
    {
        return $this->sendRequest('/enviar/documento/electronico', 'POST', $data);
    }
}
