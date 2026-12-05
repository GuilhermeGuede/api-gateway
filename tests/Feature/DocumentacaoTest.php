<?php

namespace Tests\Feature;

use Tests\TestCase;

class DocumentacaoTest extends TestCase
{
    public function test_swagger_ui_e_contrato_openapi_estao_disponiveis(): void
    {
        $this->get('/docs')
            ->assertOk()
            ->assertSee('SwaggerUIBundle', false)
            ->assertSee('/docs/openapi.yaml', false);

        $this->get('/docs/openapi.yaml')
            ->assertOk()
            ->assertHeader('content-type', 'application/yaml');

        $this->assertFileExists(public_path('openapi.yaml'));
        $this->assertStringContainsString('openapi: 3.0.3', file_get_contents(public_path('openapi.yaml')));
        $this->assertStringContainsString('/api/pagamentos', file_get_contents(public_path('openapi.yaml')));
    }
}
