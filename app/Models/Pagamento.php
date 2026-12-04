<?php

namespace App\Models;

use App\Enums\StatusPagamento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $table = 'pagamentos';

    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'valor',
        'moeda',
        'metodo_pagamento',
        'status',
        'gateway',
        'id_pagamento_gateway',
    ];

    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
            'status' => StatusPagamento::class,
        ];
    }
}
