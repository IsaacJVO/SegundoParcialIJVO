<?php

namespace App\Services;

class SoapBankService
{
    protected $wsdl;

    public function __construct()
    {
        $this->wsdl = env('SOAP_ENDPOINT');
    }

    public function consultarSaldo(string $cuenta)
    {
        // Simulado
        return 8000.00;

        // Ejemplo real:
        /*
        try {
            $client = new \SoapClient($this->wsdl);
            $resp = $client->consultarSaldo(['cuenta' => $cuenta]);
            return $resp->saldo ?? 0;
        } catch (\Exception $e) {
            return "error: ".$e->getMessage();
        }
        */
    }

    public function registrarMovimiento($tx)
    {
        // Simulado
        return ['ok' => true, 'data' => ['message' => 'Movimiento registrado SOAP']];
    }
}
