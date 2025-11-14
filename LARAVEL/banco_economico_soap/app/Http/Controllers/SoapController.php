<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use nusoap_client;
use App\Models\Cuenta;

class SoapController extends Controller
{
    public function servidor()
    {
        $server = new \nusoap_server();
        $server->configureWSDL("BancoEconomico", "urn:BancoEconomico");

        // consultarSaldo
        $server->register(
            "consultarSaldo",
            ["cuenta" => "xsd:string"],
            ["return" => "xsd:string"],
            "urn:BancoEconomico",
            "urn:BancoEconomico#consultarSaldo"
        );

        // historial (simulado)
        $server->register(
            "historial",
            ["cuenta" => "xsd:string"],
            ["return" => "xsd:string"],
            "urn:BancoEconomico",
            "urn:BancoEconomico#historial"
        );

        function consultarSaldo($cuenta)
        {
            $c = Cuenta::where("cuenta", $cuenta)->first();
            return $c ? $c->saldo : "0";
        }

        function historial($cuenta)
        {
            return "[]"; // simulación
        }

        $request = file_get_contents("php://input");
        $server->service($request);
        exit;
    }
}
