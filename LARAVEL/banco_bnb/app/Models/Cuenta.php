<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuenta extends Model
{
    protected $table = 'cuentas'; // Asegúrate que coincida con tu tabla
    protected $fillable = ['cuenta','ci','nombres','apellidos','saldo'];
    public $timestamps = false; // Si no tienes columnas created_at/updated_at
}
