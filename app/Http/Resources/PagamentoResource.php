<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PagamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome_cliente' => $this->nome_cliente,
            'email_cliente' => $this->email_cliente,
            'valor' => $this->valor,
            'moeda' => $this->moeda,
            'metodo_pagamento' => $this->metodo_pagamento,
            'status' => $this->status->value,
            'gateway' => $this->gateway,
            'id_pagamento_gateway' => $this->id_pagamento_gateway,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
