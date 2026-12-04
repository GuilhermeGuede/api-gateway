<?php

namespace Tests\Feature;

use App\Enums\StatusPagamento;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagamentoTest extends TestCase
{
    use RefreshDatabase;

    public function test_cria_pagamento_valido_com_status_pendente(): void
    {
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
}
