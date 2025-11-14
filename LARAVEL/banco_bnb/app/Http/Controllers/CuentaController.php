<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CuentaController extends Controller
{
    private $cuentas = [
        1 => ['ci' => '123456', 'nombres' => 'Juan', 'apellidos' => 'Perez', 'saldo' => 1000],
        2 => ['ci' => '789012', 'nombres' => 'Maria', 'apellidos' => 'Lopez', 'saldo' => 2500],
    ];

    public function index()
    {
        return response()->json($this->cuentas);
    }

    public function show($id)
    {
        if (!isset($this->cuentas[$id])) {
            return response()->json(['error' => 'No existe'], 404);
        }

        return response()->json($this->cuentas[$id]);
    }

    public function update(Request $request, $id)
    {
        if (!isset($this->cuentas[$id])) {
            return response()->json(['error' => 'No existe'], 404);
        }

        $this->cuentas[$id]['saldo'] = $request->input('saldo');

        return response()->json(['msg' => 'Saldo actualizado', 'cuenta' => $this->cuentas[$id]]);
    }
}
