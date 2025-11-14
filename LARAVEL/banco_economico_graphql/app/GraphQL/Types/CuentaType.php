<?php

namespace App\GraphQL\Types;

use App\Models\Cuenta;
use Rebing\GraphQL\Support\Type as GraphQLType;
use GraphQL\Type\Definition\Type;

class CuentaType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Cuenta',
        'description' => 'Una cuenta bancaria',
        'model' => Cuenta::class,
    ];

    public function fields(): array
    {
        return [
            'id' => ['type' => Type::nonNull(Type::int())],
            'cuenta' => ['type' => Type::string()],
            'ci' => ['type' => Type::string()],
            'nombres' => ['type' => Type::string()],
            'apellidos' => ['type' => Type::string()],
            'saldo' => ['type' => Type::float()],
        ];
    }
}
