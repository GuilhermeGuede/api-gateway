<?php

namespace App\Gateways;

use App\Contracts\GatewayPagamento;
use App\Exceptions\GatewayPagamentoException;
use App\Models\Pagamento;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class JuntosSeFazGateway implements GatewayPagamento
{
    public function __construct(
        private readonly string $url,
        private readonly string $token,
        private readonly int $timeout = 10,
    ) {
    }

    public function criar(Pagamento $pagamento): array
    {
        $referencia = 'pagamento-'.$pagamento->id;
        $corpo = [
            'amount' => (float) $pagamento->valor,
            'currency' => $pagamento->moeda,
            'method' => $pagamento->metodo_pagamento,
            'reference' => $referencia,
        ];

        try {
            $resposta = $this->cliente()->post(rtrim($this->url, '/').'/pix', $corpo);
        } catch (ConnectionException $e) {
            Log::error('Timeout ou falha de conexão com o gateway Juntos Se Faz.', [
                'codigo_http' => null,
                'corpo_resposta' => null,
                'erro' => $e::class,
            ]);

            throw new GatewayPagamentoException('Não foi possível conectar ao gateway de pagamentos.', null, $e);
        }

        if ($resposta->failed()) {
            Log::error('Falha na criação do pagamento no gateway Juntos Se Faz.', [
                'codigo_http' => $resposta->status(),
                'corpo_resposta' => $this->corpoSeguro($resposta->body()),
            ]);

            throw new GatewayPagamentoException(
                'O gateway recusou a criação do pagamento.',
                $resposta->status(),
            );
        }

        $dados = $resposta->json();
        $id = is_array($dados) ? ($dados['id'] ?? null) : null;
        $status = is_array($dados) ? ($dados['status'] ?? null) : null;

        if (! is_string($id) || ! is_string($status)) {
            Log::error('Resposta inválida do gateway Juntos Se Faz.', [
                'codigo_http' => $resposta->status(),
                'corpo_resposta' => $this->corpoSeguro($resposta->body()),
            ]);

            throw new GatewayPagamentoException('Resposta inválida recebida do gateway.', $resposta->status());
        }

        return ['id' => $id, 'status' => $status];
    }

    private function corpoSeguro(string $corpo): string
    {
        $seguro = $this->token === '' ? $corpo : str_replace($this->token, '[REDACTED]', $corpo);

        return (string) preg_replace('/Bearer\s+[^\s"\']+/i', 'Bearer [REDACTED]', $seguro);
    }

    private function cliente(): PendingRequest
    {
        return Http::withToken($this->token)
            ->acceptJson()
            ->asJson()
            ->timeout($this->timeout);
    }
}
