<?php

namespace App\Services;

use App\Models\Transaction;

class IntermediarioService
{
    protected $bnb;
    protected $eco;
    protected $soap;

    public function __construct(BNBRestService $bnb, EcoGraphQLService $eco, SoapBankService $soap)
    {
        $this->bnb = $bnb;
        $this->eco = $eco;
        $this->soap = $soap;
    }

    protected function elegirBanco(string $cuenta)
    {
        if (str_starts_with($cuenta, 'BNB-')) return 'bnb';
        if (str_starts_with($cuenta, 'ECO-')) return 'eco';
        if (str_starts_with($cuenta, 'SOAP-')) return 'soap';
        return 'bnb';
    }

    public function procesarTransaccion(Transaction $tx)
    {
        $bancoDestino = $this->elegirBanco($tx->cuenta_destino);

        // 1) Consultar saldo del destinatario (ejemplo: algunos bancos piden consultar saldo origen, adaptalo)
        if ($bancoDestino === 'bnb') {
            $saldo = $this->bnb->consultarSaldo($tx->cuenta_destino);
        } elseif ($bancoDestino === 'eco') {
            $saldo = $this->eco->consultarSaldo($tx->cuenta_destino);
        } else {
            $saldo = $this->soap->consultarSaldo($tx->cuenta_destino);
        }

        if (!is_numeric($saldo)) {
            return ['success' => false, 'message' => 'Error consultando saldo', 'detail' => $saldo];
        }

        if ($saldo < $tx->monto) {
            return ['success' => false, 'message' => 'Saldo insuficiente', 'balance' => $saldo];
        }

        // 2) Registrar movimiento en el banco destino
        if ($bancoDestino === 'bnb') {
            $resp = $this->bnb->registrarMovimiento($tx);
        } elseif ($bancoDestino === 'eco') {
            $resp = $this->eco->registrarMovimiento($tx);
        } else {
            $resp = $this->soap->registrarMovimiento($tx);
        }

        if (isset($resp['ok']) && $resp['ok']) {
            return ['success' => true, 'message' => 'Transacción registrada', 'bank_response' => $resp];
        }

        return ['success' => false, 'message' => 'Error registrando en banco', 'bank_response' => $resp];
    }
}
