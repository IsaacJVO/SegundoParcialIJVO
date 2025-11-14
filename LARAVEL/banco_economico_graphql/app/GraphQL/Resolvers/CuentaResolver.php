<?php

namespace App\GraphQL\Resolvers;

use App\Models\Cuenta;

class CuentaResolver
{
    public function obtener($_, array $args)
    {
        return Cuenta::where("cuenta", $args["cuenta"])->first();
    }

    public function actualizarSaldo($_, array $args)
    {
        $cuenta = Cuenta::where("cuenta", $args["cuenta"])->first();
        $cuenta->saldo = $args["nuevoSaldo"];
        $cuenta->save();
        return $cuenta;
    }
}
