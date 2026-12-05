# API de Pagamentos

API REST de uma loja virtual fictícia para criar e consultar pagamentos Pix em BRL. A aplicação registra a transação no PostgreSQL e integra a criação com o gateway Juntos Se Faz em staging.

## Arquitetura

- **HTTP**: rotas, `CriarPagamentoRequest`, controlador e `PagamentoResource`.
- **Negócio**: `ServicoPagamento`, que grava a tentativa local e coordena o gateway.
- **Integração**: `GatewayPagamento` e `JuntosSeFazGateway`, usando o cliente HTTP do Laravel.
- **Persistência**: model `Pagamento` e migrations PostgreSQL.
- **Execução**: aplicação PHP 8.3/Laravel 12 e banco PostgreSQL em Docker Compose.

## Configuração e início

1. Copie `.env.example` para `.env` e gere uma chave local:

   ```powershell
   Copy-Item .env.example .env
   docker compose run --rm app php artisan key:generate
   ```

2. Preencha `JUNTOS_SE_FAZ_TOKEN` somente se for usar o staging. Nunca versione `.env`.
3. Inicie os serviços:

   ```powershell
   docker compose up -d --build
   docker compose exec app php artisan migrate --force
   ```

## Documentação

Com os serviços ativos, acesse [Swagger UI](http://localhost:8000/docs). O contrato OpenAPI também está disponível em `/docs/openapi.yaml`.

## Endpoints

### Criar pagamento

```powershell
curl.exe -X POST http://localhost:8000/api/pagamentos `
  -H "Content-Type: application/json" `
  -d '{"nome_cliente":"Cliente Fictício","email_cliente":"cliente@example.com","valor":"149.90","moeda":"BRL","metodo_pagamento":"pix"}'
```

O servidor define o status inicial como `pendente`. Com token válido, o resultado do gateway pode convertê-lo para `aprovado`, `recusado` ou `falhou`. Se o gateway recusar, estiver indisponível ou houver timeout, a API responde `502` sem expor credenciais; a tentativa local permanece como `falhou`.

### Consultar pagamento

```powershell
curl.exe http://localhost:8000/api/pagamentos/1
```

Retorna `200` quando encontrado e `404` quando o ID local não existe. Entradas inválidas retornam `422`.

## Testes e qualidade

Os testes não fazem chamadas reais: usam `Http::fake` para sucesso, recusa e falha do gateway.

```powershell
docker compose exec app php artisan test
docker compose exec app sh -lc "find app tests -name '*.php' -print0 | xargs -0 -n1 php -l"
```

O staging externo é simulado e exige que o token do servidor esteja ativado/configurado em `JUNTOS_SE_FAZ_TOKEN`. Sem ele, a resposta esperada do gateway é erro de autenticação e a API mantém a resposta pública genérica `502`.

## Uso de inteligência artificial

O Codex foi utilizado como apoio durante o planejamento do projeto, a criação do ambiente Docker, a implementação da API de pagamentos, a integração com o gateway Juntos Se Faz, a criação dos testes e a documentação Swagger.

As decisões foram revisadas manualmente. O código foi executado no contêiner, e as migrations e os testes foram executados para validar o funcionamento da aplicação. Os testes automatizados da integração externa usam `Http::fake`, portanto não dependem de credenciais reais.

Uma chamada real ao Juntos Se Faz foi tentada com dados fictícios, mas o staging retornou `401 invalid_token`, pois o token de ativação não foi disponibilizado sem pagamento. Nenhum token ou segredo é armazenado neste repositório.
