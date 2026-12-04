<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_cliente');
            $table->string('email_cliente');
            $table->decimal('valor', 12, 2);
            $table->char('moeda', 3);
            $table->string('metodo_pagamento');
            $table->string('status');
            $table->string('gateway')->nullable();
            $table->string('id_pagamento_gateway')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
    }
};
