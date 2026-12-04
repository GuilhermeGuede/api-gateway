<?php

namespace App\Contracts;

use App\Models\Pagamento;

interface GatewayPagamento
{
    /** @return array{id: string, status: string} */
    public function criar(Pagamento $pagamento): array;
}
