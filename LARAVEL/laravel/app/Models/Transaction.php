<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'fecha',
        'cuenta_origen',
        'cuenta_destino',
        'monto',
        'status',
        'response',
        'user_id'
    ];
}
