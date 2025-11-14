<?php

namespace App\Services;

use GuzzleHttp\Client;

class BNBRestService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client(['base_uri' => env('BNB_REST_ENDPOINT')]);
    }

    public function consultarSaldo(string $cuenta)
    {
        // Simulación: si tu endpoint real existe, descomenta el bloque Guzzle y adapta
        // return 10000.00;

        try {
            // Ejemplo real (ajustar path según API real)
            // $res = $this->client->get("/account/{$cuenta}/saldo");
            // $body = json_decode($res->getBody()->getContents(), true);
            // return $body['saldo'] ?? ($body['balance'] ?? 0);

            // Simulado:
            return 10000.00;
        } catch (\Exception $e) {
            return "error: " . $e->getMessage();
        }
    }

    public function registrarMovimiento($tx)
    {
        try {
            // Ejemplo real con POST
            // $res = $this->client->post('/transaccion', ['json' => [...]]);

            // Simulado:
            return ['ok' => true, 'data' => ['message' => 'Movimiento registrado BNB']];
        } catch (\Exception $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
