<?php

namespace App\Services;

use App\Contracts\GatewayPagamento;
use App\Enums\StatusPagamento;
use App\Exceptions\GatewayPagamentoException;
use App\Models\Pagamento;

class ServicoPagamento
{
    public function __construct(private readonly GatewayPagamento $gateway)
    {
    }

    public function criar(array $dados): Pagamento
    {
        $pagamento = Pagamento::create([
            ...$dados,
            'status' => StatusPagamento::PENDENTE,
        ]);

        try {
            $retorno = $this->gateway->criar($pagamento);
        } catch (GatewayPagamentoException $e) {
            $pagamento->update(['status' => StatusPagamento::FALHOU]);
            throw $e;
        }

        $pagamento->update([
            'gateway' => 'juntos_se_faz',
            'id_pagamento_gateway' => $retorno['id'],
            'status' => $this->mapearStatus($retorno['status']),
        ]);

        return $pagamento->refresh();
    }

    public function consultar(int $id): ?Pagamento
    {
        return Pagamento::find($id);
    }

    private function mapearStatus(string $status): StatusPagamento
    {
        return match ($status) {
            'approved' => StatusPagamento::APROVADO,
            'declined' => StatusPagamento::RECUSADO,
            'failed' => StatusPagamento::FALHOU,
            default => StatusPagamento::PENDENTE,
        };
    }
}
