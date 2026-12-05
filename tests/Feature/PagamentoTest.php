<?php

namespace Tests\Feature;

use App\Enums\StatusPagamento;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class PagamentoTest extends TestCase
{
    use RefreshDatabase;

    public function test_cria_pagamento_valido_com_status_pendente(): void
    {
        Http::fake(['*' => Http::response(['id' => 'pix_teste', 'status' => 'pending'], 201)]);

        $resposta = $this->postJson('/api/pagamentos', [
            'nome_cliente' => 'Cliente Fictício',
            'email_cliente' => 'cliente@example.com',
            'valor' => '149.90',
            'moeda' => 'BRL',
            'metodo_pagamento' => 'pix',
        ]);

        $resposta->assertCreated()
            ->assertJsonPath('data.status', StatusPagamento::PENDENTE->value)
            ->assertJsonPath('data.moeda', 'BRL')
            ->assertJsonPath('data.metodo_pagamento', 'pix');

        $this->assertDatabaseHas('pagamentos', [
            'email_cliente' => 'cliente@example.com',
            'valor' => '149.90',
            'status' => StatusPagamento::PENDENTE->value,
        ]);
    }

    public function test_rejeita_dados_invalidos(): void
    {
        $resposta = $this->postJson('/api/pagamentos', [
            'nome_cliente' => '',
            'email_cliente' => 'email-invalido',
            'valor' => '10.999',
            'moeda' => 'USD',
            'metodo_pagamento' => 'cartao',
        ]);

        $resposta->assertUnprocessable()
            ->assertJsonValidationErrors([
                'nome_cliente',
                'email_cliente',
                'valor',
                'moeda',
                'metodo_pagamento',
            ]);
    }

    public function test_consulta_pagamento_inexistente_retorna_not_found(): void
    {
        $this->getJson('/api/pagamentos/999999')
            ->assertNotFound()
            ->assertJson([
                'message' => 'Pagamento não encontrado.',
            ]);
    }

    public function test_cria_pagamento_aprovado_quando_gateway_aprova(): void
    {
        Http::fake(['*' => Http::response(['id' => 'pix_aprovado', 'status' => 'approved'], 201)]);

        $this->postJson('/api/pagamentos', $this->dadosPagamento())
            ->assertCreated()
            ->assertJsonPath('data.status', StatusPagamento::APROVADO->value)
            ->assertJsonPath('data.id_pagamento_gateway', 'pix_aprovado');
    }

    public function test_recusa_do_gateway_e_convertida_para_recusado(): void
    {
        Http::fake(['*' => Http::response(['id' => 'pix_recusado', 'status' => 'declined'], 201)]);

        $this->postJson('/api/pagamentos', $this->dadosPagamento())
            ->assertCreated()
            ->assertJsonPath('data.status', StatusPagamento::RECUSADO->value);
    }

    public function test_erro_do_gateway_marca_pagamento_como_falhou(): void
    {
        config(['services.juntos_se_faz.token' => 'segredo-teste']);
        Log::shouldReceive('error')->once()->withArgs(function (string $mensagem, array $contexto): bool {
            $serializado = json_encode($contexto);

            return ($contexto['codigo_http'] ?? null) === 503
                && str_contains($contexto['corpo_resposta'] ?? '', 'sandbox_unavailable')
                && ! str_contains($serializado, 'Authorization')
                && ! str_contains($serializado, 'Bearer segredo-teste')
                && ! str_contains($serializado, 'segredo-teste');
        });
        Http::fake(['*' => Http::response([
            'error' => 'sandbox_unavailable',
            'echo' => 'Bearer segredo-teste',
        ], 503)]);

        $this->postJson('/api/pagamentos', $this->dadosPagamento())
            ->assertStatus(502)
            ->assertJsonPath('message', 'O gateway recusou a criação do pagamento.');

        $this->assertDatabaseHas('pagamentos', [
            'email_cliente' => 'cliente@example.com',
            'status' => StatusPagamento::FALHOU->value,
        ]);
    }

    private function dadosPagamento(): array
    {
        return [
            'nome_cliente' => 'Cliente Fictício',
            'email_cliente' => 'cliente@example.com',
            'valor' => '149.90',
            'moeda' => 'BRL',
            'metodo_pagamento' => 'pix',
        ];
    }
}
