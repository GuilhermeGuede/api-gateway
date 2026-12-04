<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriarPagamentoRequest;
use App\Http\Resources\PagamentoResource;
use App\Exceptions\GatewayPagamentoException;
use App\Services\ServicoPagamento;
use Illuminate\Http\JsonResponse;

class PagamentoController extends Controller
{
    public function __construct(private readonly ServicoPagamento $servicoPagamento)
    {
    }

    public function criar(CriarPagamentoRequest $request): JsonResponse
    {
        try {
            $pagamento = $this->servicoPagamento->criar($request->validated());
        } catch (GatewayPagamentoException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 502);
        }

        return (new PagamentoResource($pagamento))
            ->response()
            ->setStatusCode(201);
    }

    public function consultar(int $id): PagamentoResource|JsonResponse
    {
        $pagamento = $this->servicoPagamento->consultar($id);

        if ($pagamento === null) {
            return response()->json([
                'message' => 'Pagamento não encontrado.',
            ], 404);
        }

        return new PagamentoResource($pagamento);
    }
}
