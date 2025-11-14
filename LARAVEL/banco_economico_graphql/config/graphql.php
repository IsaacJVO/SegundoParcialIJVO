<?php

use App\GraphQL\Resolvers\CuentaResolver;
use App\GraphQL\Types\CuentaType;

return [

    'schemas' => [
        'default' => [
            'query' => [
                'cuenta' => CuentaResolver::class . '@obtener',
            ],
            'mutation' => [
                'actualizarSaldo' => CuentaResolver::class . '@actualizarSaldo',
            ],
            'types' => [
                'Cuenta' => CuentaType::class,
            ],
        ],
    ],

    'types' => [
        // tipos globales si quieres
    ],

];
