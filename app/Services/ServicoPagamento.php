<?php

namespace App\Services;

use App\Enums\StatusPagamento;
use App\Models\Pagamento;

class ServicoPagamento
{
    public function criar(array $dados): Pagamento
    {
        return Pagamento::create([
            ...$dados,
            'status' => StatusPagamento::PENDENTE,
        ]);
    }

    public function consultar(int $id): ?Pagamento
    {
        return Pagamento::find($id);
    }
}
