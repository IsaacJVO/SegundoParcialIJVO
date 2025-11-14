<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use App\Services\IntermediarioService;

class TransactionController extends Controller
{
    protected $intermediario;

    public function __construct(IntermediarioService $intermediario)
    {
        $this->intermediario = $intermediario;
    }

    public function store(Request $req)
    {
        $req->validate([
            'fecha' => 'required|string',
            'cuentaOrigen' => 'required|string',
            'cuentaDestino' => 'required|string',
            'monto' => 'required|numeric|min:0.01'
        ]);

        $tx = Transaction::create([
            'fecha' => $req->fecha,
            'cuenta_origen' => $req->cuentaOrigen,
            'cuenta_destino' => $req->cuentaDestino,
            'monto' => $req->monto,
            'user_id' => Auth::id(),
            'status' => 'pending'
        ]);

        $result = $this->intermediario->procesarTransaccion($tx);

        $tx->status = $result['success'] ? 'success' : 'failed';
        $tx->response = json_encode($result);
        $tx->save();

        return response()->json($result, $result['success'] ? 200 : 400);
    }
}
