<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('fecha');
            $table->string('cuenta_origen');
            $table->string('cuenta_destino');
            $table->decimal('monto', 15, 2);
            $table->string('status')->default('pending');
            $table->text('response')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(){
        Schema::dropIfExists('transactions');
    }
};
