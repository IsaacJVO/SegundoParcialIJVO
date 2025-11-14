<?php

namespace App\Services;

use GuzzleHttp\Client;

class EcoGraphQLService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client(['base_uri' => env('ECO_GRAPHQL_ENDPOINT')]);
    }

    public function consultarSaldo(string $cuenta)
    {
        // Simulado: devuelve saldo grande
        return 5000.00;

        // Ejemplo real:
        /*
        $query = [
            'query' => 'query($cuenta:String!){ account(cuenta:$cuenta){ saldo } }',
            'variables' => ['cuenta' => $cuenta]
        ];
        $res = $this->client->post('', ['json'=>$query]);
        $body = json_decode($res->getBody()->getContents(), true);
        return $body['data']['account']['saldo'] ?? 0;
        */
    }

    public function registrarMovimiento($tx)
    {
        // Simulado
        return ['ok' => true, 'data' => ['message' => 'Movimiento registrado ECO']];
    }
}
